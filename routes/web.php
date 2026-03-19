<?php

use App\Ai\Agents\PracticeAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ai/chat', function () {
    return view('ai.chat', [
        'history' => session('ai_chat.history', []),
        'provider' => session('ai_chat.provider', config('ai.default')),
        'model' => session('ai_chat.model', env('OPENAI_MODEL', 'gpt-4o-mini')),
    ]);
});

Route::post('/ai/chat', function (Request $request) {
    $data = $request->validate([
        'message' => ['required', 'string', 'max:2000'],
        'provider' => ['nullable', 'string', 'max:50'],
        'model' => ['nullable', 'string', 'max:100'],
    ]);

    $history = session('ai_chat.history', []);
    $provider = $data['provider'] ?: config('ai.default');
    $model = $data['model'] ?: env('OPENAI_MODEL', 'gpt-4o-mini');

    try {
        $response = PracticeAgent::make(history: $history)
            ->prompt($data['message'], provider: $provider, model: $model);
    } catch (Throwable $e) {
        return redirect('/ai/chat')->with('ai_chat.error', $e->getMessage());
    }

    $history[] = [
        'role' => 'user',
        'content' => $data['message'],
    ];

    $history[] = [
        'role' => 'assistant',
        'content' => $response->text,
        'meta' => $response->meta->toArray(),
    ];

    session([
        'ai_chat.history' => array_slice($history, -12),
        'ai_chat.provider' => $provider,
        'ai_chat.model' => $model,
    ]);

    return redirect('/ai/chat');
});

Route::post('/ai/chat/clear', function () {
    session()->forget('ai_chat');

    return redirect('/ai/chat');
});

Route::match(['GET', 'POST'], '/ai/practice', function (Request $request) {
    $prompt = $request->string('prompt')->trim()->value();
    $provider = $request->string('provider')->trim()->value() ?: null;
    $model = $request->string('model')->trim()->value() ?: null;

    if ($prompt === '') {
        return response()->json([
            'message' => 'Laravel AI SDK demo endpoint is ready.',
            'how_to_use' => [
                'browser' => '/ai/practice?prompt=What%20is%20Laravel%20AI%20SDK%3F',
                'provider_example' => '/ai/practice?provider=openai&model=gpt-4o-mini&prompt=Give%20me%203%20Laravel%20AI%20SDK%20tips',
                'artisan' => 'php artisan ai:practice "What can you do?" --provider=openai --model=gpt-4o-mini',
            ],
        ]);
    }

    $response = PracticeAgent::make()->prompt($prompt, provider: $provider, model: $model);

    return response()->json([
        'prompt' => $prompt,
        'text' => $response->text,
        'meta' => $response->meta->toArray(),
        'usage' => $response->usage->toArray(),
    ]);
});
