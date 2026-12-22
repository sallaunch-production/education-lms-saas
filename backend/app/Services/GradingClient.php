<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GradingClient
{
    /**
     * @param array{submission_id:int,question_id:int,topic?:string,expected_answer:string,student_answer:string} $payload
     * @return array{submission_id:int,question_id:int,topic:string,is_correct:bool,score:int,feedback:string}
     */
    public function grade(array $payload): array
    {
        $response = Http::baseUrl(config('services.grading.url'))
            ->timeout(config('services.grading.timeout'))
            ->retry(2, 200, throw: false)
            ->acceptJson()
            ->asJson()
            ->post('/api/v1/grade', $payload);

        if ($response->failed()) {
            throw new RuntimeException(
                'Grading service error: HTTP ' . $response->status() . ' ' . $response->body()
            );
        }

        $data = $response->json();

        if (!is_array($data) || !isset($data['is_correct'], $data['score'])) {
            throw new RuntimeException('Grading service returned an invalid response.');
        }

        return $data;
    }
}