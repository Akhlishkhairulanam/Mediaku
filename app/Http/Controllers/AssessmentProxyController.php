<?php

namespace App\Http\Controllers;

use App\Services\TelehealthApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssessmentProxyController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
    ) {}

    public function health(): JsonResponse
    {
        $response = $this->api->checkHealth();

        return response()->json($response->toArray(), $response->status ?: 503);
    }

    public function saveDraft(Request $request, string $id): JsonResponse
    {
        $answers = $request->input('answers', []);
        if (! is_array($answers)) {
            return response()->json([
                'ok' => false,
                'status' => 400,
                'message' => 'Payload answers harus berupa object JSON.',
                'errors' => [],
            ], 400);
        }

        $response = $this->api->patchAssessment($id, $answers);

        return response()->json($response->toArray(), $response->status ?: 503);
    }

    public function replaceDraft(Request $request, string $id): JsonResponse
    {
        $answers = $request->input('answers', []);
        if (! is_array($answers)) {
            return response()->json([
                'ok' => false,
                'status' => 400,
                'message' => 'Payload answers harus berupa object JSON.',
                'errors' => [],
            ], 400);
        }

        $response = $this->api->putAssessment($id, $answers);

        return response()->json($response->toArray(), $response->status ?: 503);
    }

    public function validateForm(Request $request, string $formId): JsonResponse
    {
        $answers = $request->input('answers', []);
        if (! is_array($answers)) {
            return response()->json([
                'ok' => false,
                'status' => 400,
                'message' => 'Payload answers harus berupa object JSON.',
                'errors' => [],
            ], 400);
        }

        $response = $this->api->validateForm($formId, $answers);

        return response()->json($response->toArray(), $response->status ?: 503);
    }
}

