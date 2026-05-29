<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $courses = $user->courses()->latest()->take(5)->get();
        $totalCourses = $user->courses()->count();
        $completedCourses = $user->courses()->where('status', 'completed')->count();
        $processingCourses = $user->courses()->where('status', 'processing')->count();
        $totalFlashcards = 0;
        $totalQuizzes = 0;
        
        foreach ($user->courses as $course) {
            $totalFlashcards += $course->flashcards()->count();
            if ($course->quiz) $totalQuizzes++;
        }

        return view('dashboard', compact('courses', 'totalCourses', 'completedCourses', 'processingCourses', 'totalFlashcards', 'totalQuizzes'));
    }
}
