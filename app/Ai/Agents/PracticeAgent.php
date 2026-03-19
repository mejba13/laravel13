<?php

namespace App\Ai\Agents;

use Illuminate\Support\Collection;
use Laravel\Ai\Messages\AssistantMessage;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Messages\UserMessage;
use Laravel\Ai\Promptable;
use Stringable;

class PracticeAgent implements Agent, Conversational
{
    use Promptable;

    public function __construct(
        protected array $history = [],
    ) {}

    public function instructions(): Stringable|string
    {
        return 'You are a helpful Laravel AI SDK practice assistant. Keep answers clear, short, and practical. When useful, give small Laravel-focused examples.';
    }

    /**
     * @return Message[]
     */
    public function messages(): iterable
    {
        return Collection::make($this->history)
            ->map(function (array $message): Message {
                return match ($message['role'] ?? 'user') {
                    'assistant' => new AssistantMessage($message['content'] ?? ''),
                    default => new UserMessage($message['content'] ?? ''),
                };
            })
            ->all();
    }
}
