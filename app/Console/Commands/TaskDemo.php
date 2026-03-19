<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Laravel\Prompts\Support\Logger;

use function Laravel\Prompts\info;
use function Laravel\Prompts\intro;
use function Laravel\Prompts\note;
use function Laravel\Prompts\outro;
use function Laravel\Prompts\select;
use function Laravel\Prompts\task;

class TaskDemo extends Command
{
    protected $signature = 'task:demo {example?}';
    protected $description = 'Practice all task() features — labels, logs, success, warning, error, partial streaming';

    private array $examples = [
        'basic'     => '1. Basic task — simple callback',
        'label'     => '2. Label updates — change label mid-task',
        'logs'      => '3. Scrolling logs — line() output',
        'success'   => '4. Success — sticky success message',
        'warning'   => '5. Warning — sticky warning message',
        'error'     => '6. Error — sticky error message',
        'partial'   => '7. Partial streaming — typewriter effect',
        'return'    => '8. Return value — get result from task',
        'deploy'    => '9. Full deploy simulation — all features combined',
    ];

    public function handle(): void
    {
        $example = $this->argument('example');

        if (! $example) {
            intro('  task() Practice Lab  ');
            note('The task() function: spinner + live labels + scrolling logs + sticky status messages');

            $example = select(
                label: 'Which example would you like to run?',
                options: $this->examples,
            );
        }

        match ($example) {
            'basic'   => $this->basicTask(),
            'label'   => $this->labelTask(),
            'logs'    => $this->logsTask(),
            'success' => $this->successTask(),
            'warning' => $this->warningTask(),
            'error'   => $this->errorTask(),
            'partial' => $this->partialTask(),
            'return'  => $this->returnTask(),
            'deploy'  => $this->deployTask(),
            default   => $this->error("Unknown example: {$example}"),
        };
    }

    // ─────────────────────────────────────────────
    // 1. BASIC — Simplest possible task
    // ─────────────────────────────────────────────
    private function basicTask(): void
    {
        info('BASIC TASK — Just a label and a spinner while work happens.');
        note('Code: task("Processing...", fn() => sleep(3))');

        task(
            label: 'Processing...',
            callback: function () {
                sleep(3);
            },
        );

        info('Done! The spinner ran for 3 seconds.');
    }

    // ─────────────────────────────────────────────
    // 2. LABEL — Update the label as work progresses
    // ─────────────────────────────────────────────
    private function labelTask(): void
    {
        info('LABEL UPDATES — The label changes in real-time as stages progress.');
        note('Key method: $logger->label("new text")');

        task(
            label: 'Starting deployment...',
            callback: function (Logger $logger) {
                sleep(1);
                $logger->label('Pulling latest code...');
                sleep(2);
                $logger->label('Building assets...');
                sleep(2);
                $logger->label('Clearing caches...');
                sleep(1);
                $logger->label('Deployment complete');
            },
        );

        info('Notice how the label next to the spinner kept changing!');
    }

    // ─────────────────────────────────────────────
    // 3. LOGS — Scrolling log output below the spinner
    // ─────────────────────────────────────────────
    private function logsTask(): void
    {
        info('SCROLLING LOGS — Log lines appear below the spinner and scroll.');
        note('Key method: $logger->line("log text")');

        task(
            label: 'Running test suite',
            callback: function (Logger $logger) {
                $tests = [
                    'UserRegistrationTest'   => 'passed',
                    'LoginTest'              => 'passed',
                    'PasswordResetTest'      => 'passed',
                    'ProfileUpdateTest'      => 'passed',
                    'PostCreationTest'       => 'passed',
                    'CommentTest'            => 'passed',
                    'ApiAuthenticationTest'  => 'passed',
                    'RateLimitTest'          => 'passed',
                    'FileUploadTest'         => 'passed',
                    'NotificationTest'       => 'passed',
                    'SearchIndexTest'        => 'passed',
                    'CacheInvalidationTest'  => 'passed',
                ];

                foreach ($tests as $test => $status) {
                    $logger->line("  ✓ {$test} ({$status})");
                    usleep(400_000);
                }

                $logger->line('');
                $logger->line("Tests: " . count($tests) . " passed, 0 failed");
            },
            limit: 6, // Show max 6 log lines at a time (older ones scroll away)
        );

        info('Older log lines scrolled off as new ones appeared (limit: 6 visible).');
    }

    // ─────────────────────────────────────────────
    // 4. SUCCESS — Task finishes with a green sticky message
    // ─────────────────────────────────────────────
    private function successTask(): void
    {
        info('SUCCESS — A sticky success message stays on screen after the spinner stops.');
        note('Key method: $logger->success("message")');

        task(
            label: 'Installing dependencies',
            callback: function (Logger $logger) {
                $packages = ['laravel/framework', 'laravel/sanctum', 'laravel/prompts', 'guzzlehttp/guzzle'];

                foreach ($packages as $pkg) {
                    $logger->line("Installing {$pkg}...");
                    usleep(800_000);
                }

                $logger->success('4 packages installed successfully.');
            },
        );

        info('The success message stays visible — it does not scroll away.');
    }

    // ─────────────────────────────────────────────
    // 5. WARNING — Task finishes with an orange/yellow sticky warning
    // ─────────────────────────────────────────────
    private function warningTask(): void
    {
        info('WARNING — A sticky warning message for non-critical issues.');
        note('Key method: $logger->warning("message")');

        task(
            label: 'Checking application health',
            callback: function (Logger $logger) {
                $logger->line('Checking database connection... OK');
                usleep(500_000);
                $logger->line('Checking cache driver... OK');
                usleep(500_000);
                $logger->line('Checking queue connection... OK');
                usleep(500_000);
                $logger->line('Checking APP_DEBUG... true');
                usleep(500_000);

                $logger->warning('APP_DEBUG is enabled — disable in production!');
            },
        );

        info('Warning messages persist on screen so users do not miss them.');
    }

    // ─────────────────────────────────────────────
    // 6. ERROR — Task finishes with a red sticky error
    // ─────────────────────────────────────────────
    private function errorTask(): void
    {
        info('ERROR — A sticky error message for failures.');
        note('Key method: $logger->error("message")');

        task(
            label: 'Connecting to payment gateway',
            callback: function (Logger $logger) {
                $logger->line('Resolving api.stripe.com...');
                usleep(800_000);
                $logger->label('Attempting connection...');
                sleep(1);
                $logger->line('Connection attempt 1: timeout');
                usleep(500_000);
                $logger->label('Retrying...');
                $logger->line('Connection attempt 2: timeout');
                sleep(1);
                $logger->line('Connection attempt 3: refused');
                usleep(500_000);

                $logger->error('Failed to connect to payment gateway after 3 attempts.');
            },
        );

        info('The error message sticks around so the user sees exactly what failed.');
    }

    // ─────────────────────────────────────────────
    // 7. PARTIAL — Streaming text (like AI/LLM output)
    // ─────────────────────────────────────────────
    private function partialTask(): void
    {
        info('PARTIAL STREAMING — Text builds up character by character (like AI output).');
        note('Key methods: $logger->partial("chunk"), $logger->commitPartial()');

        task(
            label: 'Generating AI summary',
            callback: function (Logger $logger) {
                $text = "Laravel Prompts provides beautiful, user-friendly CLI forms. "
                      . "The task() function is the newest addition, "
                      . "bringing live spinners and scrolling logs to your Artisan commands.";

                // Stream character by character (like an LLM response)
                foreach (str_split($text, 3) as $chunk) {
                    $logger->partial($chunk);
                    usleep(50_000);
                }

                // Commit the partial — done streaming
                $logger->commitPartial();
                usleep(300_000);

                $logger->success('Summary generated.');
            },
        );

        info('partial() replaces the same line as text builds up. commitPartial() finalizes it.');
    }

    // ─────────────────────────────────────────────
    // 8. RETURN VALUE — Get data back from a task
    // ─────────────────────────────────────────────
    private function returnTask(): void
    {
        info('RETURN VALUE — task() returns whatever the callback returns.');
        note('$result = task("...", fn() => ["count" => 42])');

        $result = task(
            label: 'Counting database records',
            callback: function (Logger $logger) {
                $counts = [];
                $tables = ['users' => 156, 'posts' => 1024, 'comments' => 4891, 'tags' => 47];

                foreach ($tables as $table => $count) {
                    $logger->line("Counting {$table}... {$count} records");
                    $counts[$table] = $count;
                    usleep(600_000);
                }

                $logger->success('All tables counted.');

                return $counts;
            },
        );

        info('Returned data: ' . json_encode($result));
    }

    // ─────────────────────────────────────────────
    // 9. FULL DEPLOY — Everything combined
    // ─────────────────────────────────────────────
    private function deployTask(): void
    {
        intro('  MyApp Deployment Pipeline  ');

        // Step 1: Pull code (label updates)
        task(
            label: 'Pulling latest code',
            callback: function (Logger $logger) {
                $logger->line('git fetch origin main');
                usleep(500_000);
                $logger->line('git merge origin/main');
                usleep(800_000);
                $logger->line('Already up to date.');
                usleep(300_000);
                $logger->success('Code is up to date.');
            },
        );

        // Step 2: Install dependencies (label + logs)
        task(
            label: 'Installing dependencies',
            callback: function (Logger $logger) {
                $logger->label('Running composer install...');
                $logger->line('Loading composer repositories...');
                usleep(500_000);
                $logger->line('Resolving dependencies...');
                usleep(800_000);
                $logger->line('Package operations: 3 installs, 5 updates, 0 removals');
                usleep(500_000);

                $logger->label('Running npm ci...');
                $logger->line('npm ci --production');
                usleep(800_000);
                $logger->line('added 847 packages in 4.2s');
                usleep(300_000);

                $logger->success('All dependencies installed.');
            },
        );

        // Step 3: Build assets (logs)
        task(
            label: 'Building frontend assets',
            callback: function (Logger $logger) {
                $logger->line('vite build --mode production');
                usleep(500_000);
                $logger->line('transforming (128) modules...');
                usleep(800_000);
                $logger->line('rendering chunks (12)...');
                usleep(600_000);
                $logger->line('dist/assets/app-3f2a1b.js   142.3 kB │ gzip: 45.1 kB');
                usleep(300_000);
                $logger->line('dist/assets/app-7c4e2d.css   28.7 kB │ gzip: 6.2 kB');
                usleep(300_000);
                $logger->success('Assets built for production.');
            },
        );

        // Step 4: Run migrations (logs)
        task(
            label: 'Running database migrations',
            callback: function (Logger $logger) {
                $logger->line('Migrating: 2026_03_19_add_status_to_orders');
                usleep(800_000);
                $logger->line('Migrated:  2026_03_19_add_status_to_orders (45ms)');
                usleep(300_000);
                $logger->success('Migrations complete.');
            },
        );

        // Step 5: Health check (warning example)
        task(
            label: 'Running health checks',
            callback: function (Logger $logger) {
                $logger->line('Database .......... OK');
                usleep(400_000);
                $logger->line('Cache ............. OK');
                usleep(400_000);
                $logger->line('Queue ............. OK');
                usleep(400_000);
                $logger->line('Storage ........... OK');
                usleep(400_000);
                $logger->line('Debug mode ........ ON');
                usleep(300_000);

                $logger->warning('APP_DEBUG is enabled — remember to disable for production.');
            },
        );

        // Step 6: Clear caches
        task(
            label: 'Clearing caches',
            callback: function (Logger $logger) {
                $caches = ['config', 'route', 'view', 'event'];
                foreach ($caches as $cache) {
                    $logger->line("Clearing {$cache} cache...");
                    usleep(400_000);
                }
                $logger->success('All caches cleared.');
            },
        );

        outro('  Deployment complete!  ');
    }
}
