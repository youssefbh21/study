<?php
namespace App\Services;

use App\Models\Course;
use App\Models\Summary;
use App\Models\Roadmap;
use App\Models\Flashcard;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CourseProcessingService
{
    public function __construct(
        private GeminiService $gemini,
        private FileProcessingService $fileProcessor
    ) {}

    public function process(Course $course): void
    {
        try {
            // Update status to processing
            $course->update(['status' => 'processing', 'progress' => 5]);

            // Step 1: Extract text from file
            $filePath = Storage::disk('local')->path($course->file_path);
            if (!file_exists($filePath)) {
                throw new \Exception("File not found at path: {$filePath}");
            }
            
            $extractedText = $this->fileProcessor->extractText($filePath, $course->file_type);
            
            if (empty($extractedText)) {
                throw new \Exception('Could not extract text from file');
            }

            $course->update(['extracted_text' => $extractedText, 'progress' => 20]);

            // Step 2: Generate Summary
            $summaryContent = $this->gemini->generateSummary($extractedText);
            Summary::updateOrCreate(
                ['course_id' => $course->id],
                ['content' => $summaryContent, 'language' => 'en']
            );
            $course->update(['progress' => 45]);

            // Step 3: Generate Roadmap
            $roadmapSteps = $this->gemini->generateRoadmap($extractedText);
            if (!empty($roadmapSteps)) {
                Roadmap::updateOrCreate(
                    ['course_id' => $course->id],
                    ['steps' => $roadmapSteps]
                );
            }
            $course->update(['progress' => 60]);

            // Step 4: Generate Flashcards
            $flashcardData = $this->gemini->generateFlashcards($extractedText);
            if (!empty($flashcardData)) {
                $course->flashcards()->delete();
                foreach ($flashcardData as $index => $card) {
                    Flashcard::create([
                        'course_id' => $course->id,
                        'question'  => $card['question'] ?? '',
                        'answer'    => $card['answer'] ?? '',
                        'order'     => $index,
                    ]);
                }
            }
            $course->update(['progress' => 80]);

            // Step 5: Generate Quiz
            $quizData = $this->gemini->generateQuiz($extractedText);
            if (!empty($quizData)) {
                $quiz = Quiz::updateOrCreate(
                    ['course_id' => $course->id],
                    ['title' => 'Knowledge Check: ' . $course->title, 'total_questions' => count($quizData)]
                );
                $quiz->questions()->delete();
                foreach ($quizData as $index => $q) {
                    QuizQuestion::create([
                        'quiz_id'        => $quiz->id,
                        'question'       => $q['question'] ?? '',
                        'options'        => $q['options'] ?? [],
                        'correct_answer' => $q['correct_answer'] ?? '',
                        'explanation'    => $q['explanation'] ?? '',
                        'order'          => $index,
                    ]);
                }
            }

            // Mark as completed
            $course->update(['status' => 'completed', 'progress' => 100]);

        } catch (\Exception $e) {
            Log::error('Course processing failed', ['course_id' => $course->id, 'error' => $e->getMessage()]);
            $course->update(['status' => 'failed', 'progress' => 0]);
        }
    }
}
