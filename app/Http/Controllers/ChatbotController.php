<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController
{
public function aiReply(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $message = $request->input('message');

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . env('DEEPSEEK_API_KEY'),
                'HTTP-Referer' => 'https://yourdomain.com',  // Required for OpenRouter
                'X-Title' => 'YourSiteName',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-r1:free',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful assistant for a charity website. ' .
                                     'Keep responses concise and friendly. ' .
                                     'Focus on answering questions about donations, campaigns, and helping people.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $message
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 500,
            ]);

            if ($response->failed()) {
                Log::error('DeepSeek API Error', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                throw new \Exception("API request failed");
            }

            $reply = $response->json('choices.0.message.content') ??
                     "Sorry, I couldn't generate a response right now.";

            return response()->json(['reply' => $reply]);

        } catch (\Exception $e) {
            Log::error('Chatbot Error: '.$e->getMessage());
            return response()->json([
                'reply' => "Sorry, our chatbot is currently unavailable. Please try again later."
            ], 500);
        }
    }


}

