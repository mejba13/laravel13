<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Laravel\Prompts\Support\Logger;

use function Laravel\Prompts\clear;
use function Laravel\Prompts\grid;
use function Laravel\Prompts\info;
use function Laravel\Prompts\intro;
use function Laravel\Prompts\note;
use function Laravel\Prompts\notify;
use function Laravel\Prompts\outro;
use function Laravel\Prompts\pause;
use function Laravel\Prompts\select;
use function Laravel\Prompts\stream;
use function Laravel\Prompts\task;
use function Laravel\Prompts\title;
use function Laravel\Prompts\warning;

class NewPrimitivesDemo extends Command
{
    protected $signature = 'primitives:demo {feature?}';
    protected $description = 'Hands-on demo of the 5 new Laravel Prompts v0.3.15 primitives';

    private array $features = [
        'all'      => 'Run all 5 demos sequentially',
        'task'     => '1. task()   — Live spinner + logs + sticky status',
        'stream'   => '2. stream() — Streaming text with fade-in effect',
        'notify'   => '3. notify() — Native OS desktop notification',
        'grid'     => '4. grid()   — Responsive grid layout',
        'title'    => '5. title()  — Set terminal window/tab title',
    ];

    public function handle(): void
    {
        $feature = $this->argument('feature');

        if (! $feature) {
            intro('  5 New Primitives — Laravel Prompts v0.3.15  ');

            $feature = select(
                label: 'Which new primitive would you like to test?',
                options: $this->features,
                default: 'all',
            );
        }

        if ($feature === 'all') {
            $this->demoTask();
            pause('Press Enter for next demo: stream()...');
            $this->demoStream();
            pause('Press Enter for next demo: notify()...');
            $this->demoNotify();
            pause('Press Enter for next demo: grid()...');
            $this->demoGrid();
            pause('Press Enter for next demo: title()...');
            $this->demoTitle();
            outro('  All 5 new primitives demoed!  ');
            return;
        }

        match ($feature) {
            'task'   => $this->demoTask(),
            'stream' => $this->demoStream(),
            'notify' => $this->demoNotify(),
            'grid'   => $this->demoGrid(),
            'title'  => $this->demoTitle(),
            default  => warning("Unknown feature: {$feature}"),
        };
    }

    // ─────────────────────────────────────────────
    // 1. TASK — The headline feature
    // ─────────────────────────────────────────────
    private function demoTask(): void
    {
        intro('  1. task() — Live Spinner + Logs + Sticky Status  ');
        note('Watch the spinner, label changes, scrolling logs, and sticky messages.');

        // Example A: Label updates
        info('Example A: Label changes mid-task');
        task(
            label: 'Starting deployment...',
            callback: function (Logger $logger) {
                sleep(1);
                $logger->label('Pulling latest code...');
                sleep(1);
                $logger->label('Installing dependencies...');
                sleep(1);
                $logger->label('Building assets...');
                sleep(1);
                $logger->label('Clearing caches...');
                sleep(1);
                $logger->success('Deployment complete.');
            },
        );

        // Example B: Scrolling log lines
        info('Example B: Scrolling log output');
        task(
            label: 'Running test suite',
            callback: function (Logger $logger) {
                $tests = [
                    'UserTest'          => '12ms',
                    'AuthTest'          => '45ms',
                    'PostTest'          => '23ms',
                    'CommentTest'       => '18ms',
                    'ApiTest'           => '67ms',
                    'NotificationTest'  => '31ms',
                    'SearchTest'        => '54ms',
                    'UploadTest'        => '29ms',
                ];

                foreach ($tests as $test => $time) {
                    $logger->line("  ✓ {$test} ({$time})");
                    usleep(500_000);
                }

                $logger->line('');
                $logger->line('Tests: 8 passed, 0 failed');
                $logger->success('All tests passed.');
            },
            limit: 5, // Only 5 visible lines — older ones scroll away
        );

        // Example C: Warning
        info('Example C: Finishes with a warning');
        task(
            label: 'Checking environment',
            callback: function (Logger $logger) {
                $logger->line('Database ........ OK');
                usleep(400_000);
                $logger->line('Cache ........... OK');
                usleep(400_000);
                $logger->line('Queue ........... OK');
                usleep(400_000);
                $logger->line('Debug mode ...... ON');
                usleep(400_000);
                $logger->warning('APP_DEBUG is true — disable before going to production!');
            },
        );

        // Example D: Error
        info('Example D: Finishes with an error');
        task(
            label: 'Connecting to payment gateway',
            callback: function (Logger $logger) {
                $logger->line('Resolving api.stripe.com...');
                usleep(800_000);
                $logger->label('Attempt 1 of 3...');
                $logger->line('Connection timeout');
                sleep(1);
                $logger->label('Attempt 2 of 3...');
                $logger->line('Connection timeout');
                sleep(1);
                $logger->label('Attempt 3 of 3...');
                $logger->line('Connection refused');
                usleep(500_000);
                $logger->error('Failed after 3 attempts — check network settings.');
            },
        );

        // Example E: Return value
        info('Example E: Getting a return value from task()');
        $stats = task(
            label: 'Counting database records',
            callback: function (Logger $logger) {
                $tables = ['users' => 156, 'posts' => 1024, 'comments' => 4891];

                foreach ($tables as $table => $count) {
                    $logger->line("{$table}: {$count} records");
                    usleep(600_000);
                }

                $logger->success('Count complete.');

                return $tables; // This gets returned!
            },
        );

        info('Returned: ' . json_encode($stats));
    }

    // ─────────────────────────────────────────────
    // 2. STREAM — Fade-in text like AI output
    // ─────────────────────────────────────────────
    private function demoStream(): void
    {
        intro('  2. stream() — Streaming Text with Fade-In  ');
        note('Watch text appear chunk by chunk with a beautiful fade effect.');

        // Example A: Simple streaming
        info('Example A: Simple text streaming');
        $s = stream();
        $text = "Laravel Prompts v0.3.15 introduces the stream() primitive. "
              . "It displays text with a beautiful fade-in animation, "
              . "perfect for showing AI-generated content in real-time.";

        foreach (str_split($text, 3) as $chunk) {
            $s->append($chunk);
            usleep(50_000);
        }
        $s->close();

        info('');

        // Example B: Simulate AI response
        info('Example B: Simulated AI chatbot response');
        $s = stream();
        $response = [
            "To create a model in Laravel, ",
            "use the Artisan command:\n\n",
            "```\n",
            "php artisan make:model Post",
            " --migration",
            " --factory",
            " --seed\n",
            "```\n\n",
            "This generates:\n",
            "- `app/Models/Post.php`\n",
            "- A migration file\n",
            "- A factory class\n",
            "- A seeder class",
        ];

        foreach ($response as $chunk) {
            $s->append($chunk);
            usleep(150_000);
        }
        $s->close();

        info('');
        info('stream() is ideal for LLM APIs that return tokens one at a time.');
    }

    // ─────────────────────────────────────────────
    // 3. NOTIFY — Desktop notification
    // ─────────────────────────────────────────────
    private function demoNotify(): void
    {
        intro('  3. notify() — Native OS Desktop Notification  ');
        note('This sends a REAL notification to your macOS/Linux notification center.');

        // Simple notification
        info('Sending notification...');
        notify(
            title: 'Laravel Prompts Demo',
            body: 'This notification was sent from your Artisan command!',
            subtitle: 'New in v0.3.15',
        );
        info('Check your notification center! A notification should have appeared.');

        // Use case: after a long task
        info('');
        info('Real-world example: Notify after a long build...');
        task(
            label: 'Building production assets',
            callback: function (Logger $logger) {
                $logger->line('Compiling CSS...');
                sleep(1);
                $logger->line('Bundling JavaScript...');
                sleep(1);
                $logger->line('Optimizing images...');
                sleep(1);
                $logger->success('Build complete in 3.2s');
            },
        );

        notify(
            title: 'Build Complete',
            body: 'Production assets compiled successfully in 3.2s.',
            sound: 'default', // Plays a sound on macOS
        );

        info('A second notification appeared — with sound!');
    }

    // ─────────────────────────────────────────────
    // 4. GRID — Responsive column layout
    // ─────────────────────────────────────────────
    private function demoGrid(): void
    {
        intro('  4. grid() — Responsive Grid Layout  ');
        note('Items flow into columns based on terminal width.');

        // Example A: Laravel packages
        info('Example A: Laravel packages in a grid');
        grid([
            'laravel/framework',
            'laravel/sanctum',
            'laravel/horizon',
            'laravel/telescope',
            'laravel/cashier',
            'laravel/socialite',
            'laravel/scout',
            'laravel/breeze',
            'laravel/jetstream',
            'laravel/pint',
            'laravel/sail',
            'laravel/prompts',
            'laravel/folio',
            'laravel/pennant',
            'laravel/reverb',
            'laravel/pulse',
        ]);

        info('');

        // Example B: Artisan commands
        info('Example B: Available commands in a grid');
        grid([
            'make:model',
            'make:controller',
            'make:migration',
            'make:seeder',
            'make:factory',
            'make:middleware',
            'make:request',
            'make:resource',
            'make:event',
            'make:listener',
            'make:job',
            'make:mail',
            'make:notification',
            'make:policy',
            'make:rule',
            'make:command',
        ]);

        info('');

        // Example C: With custom width
        info('Example C: Narrow grid (maxWidth: 40)');
        grid(
            items: ['PHP', 'JavaScript', 'Python', 'Rust', 'Go', 'Ruby'],
            maxWidth: 40,
        );

        info('');
        info('Compare this to table() — grid uses horizontal space much better for short items.');
    }

    // ─────────────────────────────────────────────
    // 5. TITLE — Set terminal tab title
    // ─────────────────────────────────────────────
    private function demoTitle(): void
    {
        intro('  5. title() — Set Terminal Window Title  ');
        note('Look at your terminal TAB — the title will change!');

        info('Setting title to: "MyApp - Dashboard"');
        title('MyApp - Dashboard');
        sleep(2);

        info('Changing title to: "MyApp - Deploying..."');
        title('MyApp - Deploying...');
        sleep(2);

        info('Changing title to: "MyApp - Deploy Complete"');
        title('MyApp - Deploy Complete');
        sleep(2);

        // Reset
        title('Terminal');
        info('Title reset to "Terminal".');
        info('');
        info('Use case: When you have 5+ terminal tabs, instantly see which command runs where.');
    }
}
