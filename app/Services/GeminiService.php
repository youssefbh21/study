<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key') ?? env('GEMINI_API_KEY') ?? '';
    }

    public function generate(string $prompt): string
    {
        if (empty($this->apiKey)) {
            Log::error('Gemini API key is not configured.');
            return 'Gemini API key is not configured. Please add GEMINI_API_KEY to your .env file.';
        }

        try {
            $response = Http::timeout(120)->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 8192,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            }

            Log::error('Gemini API error', ['status' => $response->status(), 'body' => $response->body()]);
            return '';
        } catch (\Exception $e) {
            Log::error('Gemini Service exception', ['message' => $e->getMessage()]);
            return '';
        }
    }

    public function generateSummary(string $text): string
    {
        $prompt = "You are an expert academic summarizer. Analyze the following course material and generate a comprehensive, well-structured summary in HTML format using <h2>, <h3>, <p>, <ul>, <li>, <strong> tags only. Include:\n\n- Main topics covered\n- Key concepts and definitions\n- Important points to remember\n- Core learning outcomes\n\nCourse Material:\n\n" . substr($text, 0, 15000);
        return $this->generate($prompt);
    }

    public function generateRoadmap(string $text): array
    {
        $prompt = "You are a curriculum designer. Based on the following course material, create a structured learning roadmap with 5-8 steps. Return ONLY a valid JSON array (no markdown, no code blocks) in this exact format:\n[{\"order\": 1, \"title\": \"Step Title\", \"description\": \"What you will learn in this step\", \"duration\": \"2-3 hours\"}]\n\nCourse Material:\n\n" . substr($text, 0, 10000);
        
        $response = $this->generate($prompt);
        // Clean up response - remove markdown code blocks if present
        $response = preg_replace('/```json\s*/i', '', $response);
        $response = preg_replace('/```\s*/i', '', $response);
        $response = trim($response);
        
        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function generateFlashcards(string $text): array
    {
        $prompt = "You are a flashcard creator. Based on the following course material, generate 10-15 high-quality flashcard pairs for studying. Return ONLY a valid JSON array (no markdown, no code blocks) in this exact format:\n[{\"question\": \"Question here?\", \"answer\": \"Complete answer here\"}]\n\nCourse Material:\n\n" . substr($text, 0, 10000);
        
        $response = $this->generate($prompt);
        $response = preg_replace('/```json\s*/i', '', $response);
        $response = preg_replace('/```\s*/i', '', $response);
        $response = trim($response);
        
        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function generateQuiz(string $text): array
    {
        $prompt = "You are a quiz generator. Based on the following course material, create 10 multiple-choice questions. Return ONLY a valid JSON array (no markdown, no code blocks) in this exact format:\n[{\"question\": \"Question text?\", \"options\": [\"A) Option1\", \"B) Option2\", \"C) Option3\", \"D) Option4\"], \"correct_answer\": \"A) Option1\", \"explanation\": \"Brief explanation\"}]\n\nCourse Material:\n\n" . substr($text, 0, 10000);
        
        $response = $this->generate($prompt);
        $response = preg_replace('/```json\s*/i', '', $response);
        $response = preg_replace('/```\s*/i', '', $response);
        $response = trim($response);
        
        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function chat(string $message, string $context, array $history = []): string
    {
        $historyText = '';
        foreach (array_slice($history, -6) as $msg) {
            $role = $msg['role'] === 'user' ? 'User' : 'Assistant';
            $historyText .= "$role: {$msg['content']}\n";
        }
        
        $prompt = "You are an intelligent AI tutor helping a student understand their course material. Be helpful, clear, and educational.\n\nCourse Context (use this to answer questions):\n" . substr($context, 0, 8000) . "\n\nConversation History:\n{$historyText}\nUser: {$message}\n\nAssistant:";
        
        return $this->generate($prompt);
    }
}
