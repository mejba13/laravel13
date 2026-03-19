<?php

use App\Ai\Agents\PracticeAgent;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ai:practice {prompt=Explain what Laravel AI SDK does in one short paragraph.} {--provider=} {--model=}', function (string $prompt) {
    $provider = $this->option('provider') ?: null;
    $model = $this->option('model') ?: null;

    try {
        $response = PracticeAgent::make()->prompt($prompt, provider: $provider, model: $model);
    } catch (Throwable $e) {
        $this->error($e->getMessage());
        $this->newLine();
        $this->line('Set `AI_PROVIDER` plus a matching API key in `.env`, or pass `--provider=` explicitly.');

        return Command::FAILURE;
    }

    $this->info($response->text);
    $this->newLine();
    $this->table(
        ['provider', 'model', 'prompt_tokens', 'completion_tokens'],
        [[
            $response->meta->provider ?? 'n/a',
            $response->meta->model ?? 'n/a',
            $response->usage->promptTokens,
            $response->usage->completionTokens,
        ]],
    );

    return Command::SUCCESS;
})->purpose('Send a prompt through the Laravel AI SDK');
