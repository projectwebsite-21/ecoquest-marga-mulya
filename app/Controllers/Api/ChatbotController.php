<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Services\AiAssistantService;

final class ChatbotController extends Controller
{
    public function ask(): void
    {
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '', true);
        $question = is_array($payload)
            ? (string) ($payload['question'] ?? '')
            : (string) ($_POST['question'] ?? '');
        $lang = (is_array($payload) && (($payload['lang'] ?? 'id') === 'en')) ? 'en' : 'id';

        $result = (new AiAssistantService())->answer($question, $lang);
        $this->json($result);
    }
}