<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqService;
use App\Services\Website_Data_Collector_Service;

class AiAssistantController extends Controller
{
    protected GroqService $groq;

    public function __construct(GroqService $groq)
    {
        $this->groq = $groq;
    }

    public function index()
    {
         return view('groq.index');
    }

    public function ask(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:2000',
        ]);

        try {
            $answer = $this->groq->ask($validated['question']);

            return response()->json([
                'success' => true,
                'answer' => $answer,
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'AI is currently unavailable. Please try again.',
            ], 500);
        }
    }
}
