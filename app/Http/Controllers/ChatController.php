<?php
namespace App\Http\Controllers;

use App\Models\AiMessage;
use App\Models\Course;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ChatController extends Controller
{
    public function __construct(private GeminiService $gemini) {}

    public function send(Request $request, Course $course)
    {
        Gate::authorize('view', $course);
        $request->validate(['message' => 'required|string|max:2000']);

        // Save user message
        AiMessage::create([
            'course_id' => $course->id,
            'user_id'   => Auth::id(),
            'role'      => 'user',
            'content'   => $request->message,
        ]);

        // Get conversation history
        $history = $course->aiMessages->map(fn($m) => ['role' => $m->role, 'content' => $m->content])->toArray();

        // Generate AI response
        $context = $course->extracted_text ?? $course->title;
        $aiResponse = $this->gemini->chat($request->message, $context, $history);

        // Save AI message
        $msg = AiMessage::create([
            'course_id' => $course->id,
            'user_id'   => Auth::id(),
            'role'      => 'assistant',
            'content'   => $aiResponse,
        ]);

        return response()->json([
            'message' => $aiResponse,
            'created_at' => $msg->created_at->format('H:i'),
        ]);
    }

    public function clear(Course $course)
    {
        Gate::authorize('view', $course);
        $course->aiMessages()->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Chat cleared.');
    }
}
