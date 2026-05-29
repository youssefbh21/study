<?php
namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\CourseProcessingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function __construct(private CourseProcessingService $processor) {}

    public function index()
    {
        $courses = Auth::user()->courses()->latest()->paginate(12);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file'        => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:51200', // 50MB
        ]);

        $file = $request->file('file');
        $fileType = strtolower($file->getClientOriginalExtension());
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('courses/' . Auth::id(), 'local');

        $course = Course::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'description' => $request->description,
            'file_path'   => $filePath,
            'file_type'   => $fileType,
            'file_name'   => $fileName,
            'file_size'   => $file->getSize(),
            'status'      => 'pending',
        ]);

        // Process immediately (in production, use a Job/Queue, but here we process synchronously)
        $this->processor->process($course);

        return redirect()->route('courses.show', $course)->with('success', 'Course uploaded and processed successfully!');
    }

    public function show(Course $course)
    {
        Gate::authorize('view', $course);
        $course->load(['summary', 'roadmap', 'flashcards', 'quiz.questions', 'aiMessages']);
        return view('courses.show', compact('course'));
    }

    public function destroy(Course $course)
    {
        Gate::authorize('delete', $course);
        
        try {
            Storage::disk('local')->delete($course->file_path);
        } catch (\Exception $e) {
            // Log warning but proceed with deletion
            \Illuminate\Support\Facades\Log::warning("Could not delete file: " . $e->getMessage());
        }
        
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }

    public function status(Course $course)
    {
        Gate::authorize('view', $course);
        return response()->json([
            'status'   => $course->status,
            'progress' => $course->progress,
        ]);
    }
}
