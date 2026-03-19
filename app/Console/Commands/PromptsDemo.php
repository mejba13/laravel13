<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use function Laravel\Prompts\text;
use function Laravel\Prompts\textarea;
use function Laravel\Prompts\number;
use function Laravel\Prompts\password;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\select;
use function Laravel\Prompts\multiselect;
use function Laravel\Prompts\suggest;
use function Laravel\Prompts\search;
use function Laravel\Prompts\multisearch;
use function Laravel\Prompts\pause;
use function Laravel\Prompts\table;
use function Laravel\Prompts\spin;
use function Laravel\Prompts\progress;
use function Laravel\Prompts\task;
use function Laravel\Prompts\note;
use function Laravel\Prompts\warning;
use function Laravel\Prompts\error;
use function Laravel\Prompts\info;
use function Laravel\Prompts\intro;
use function Laravel\Prompts\outro;
use function Laravel\Prompts\alert;

use Laravel\Prompts\Support\Logger;

class PromptsDemo extends Command
{
    protected $signature = 'prompts:demo {feature?}';
    protected $description = 'Interactive demo of all Laravel Prompts features';

    private array $features = [
        'all'         => 'Run all demos sequentially',
        'text'        => 'Single-line text input',
        'textarea'    => 'Multi-line text input',
        'number'      => 'Numeric input with arrows',
        'password'    => 'Masked password input',
        'confirm'     => 'Yes/No confirmation',
        'select'      => 'Pick one from a list',
        'multiselect' => 'Pick multiple from a list',
        'suggest'     => 'Text with autocomplete',
        'search'      => 'Search through options',
        'multisearch' => 'Search + pick multiple',
        'pause'       => 'Pause and wait for Enter',
        'table'       => 'Display formatted table',
        'spin'        => 'Spinner while processing',
        'progress'    => 'Progress bar',
        'task'        => 'Task with live status (NEW v0.3.15)',
        'messages'    => 'Info, warning, error, alert, note',
        'intro-outro' => 'Intro & outro messages',
    ];

    public function handle(): void
    {
        $feature = $this->argument('feature');

        if (! $feature) {
            intro('  Laravel Prompts v0.3.15 — Interactive Demo  ');

            $feature = select(
                label: 'Which feature would you like to explore?',
                options: $this->features,
                default: 'all',
            );
        }

        if ($feature === 'all') {
            $this->demoIntroOutro();
            $this->demoText();
            $this->demoTextarea();
            $this->demoNumber();
            $this->demoPassword();
            $this->demoConfirm();
            $this->demoSelect();
            $this->demoMultiselect();
            $this->demoSuggest();
            $this->demoSearch();
            $this->demoMultisearch();
            $this->demoTable();
            $this->demoSpin();
            $this->demoProgress();
            $this->demoTask();
            $this->demoMessages();
            $this->demoPause();
            outro('  All demos complete! You are now a Prompts pro.  ');
            return;
        }

        $method = 'demo' . str_replace('-', '', ucfirst($feature));
        if (method_exists($this, $method)) {
            $this->{$method}();
        } else {
            error("Unknown feature: {$feature}");
        }
    }

    // ─────────────────────────────────────────────
    // 1. TEXT — Single-line input
    // ─────────────────────────────────────────────
    private function demoText(): void
    {
        info('── TEXT INPUT ──');

        $name = text(
            label: 'What is your name?',
            placeholder: 'e.g. Taylor Otwell',
            default: '',
            required: 'Your name is required.',
            validate: fn(string $value) => strlen($value) < 2
                ? 'Name must be at least 2 characters.'
                : null,
            hint: 'This will be used throughout the demo.',
        );

        info("Hello, {$name}! Welcome to the demo.");
    }

    // ─────────────────────────────────────────────
    // 2. TEXTAREA — Multi-line input
    // ─────────────────────────────────────────────
    private function demoTextarea(): void
    {
        info('── TEXTAREA INPUT ──');

        $bio = textarea(
            label: 'Tell us about yourself:',
            placeholder: 'Write a short bio...',
            required: false,
            hint: 'Press Enter for new lines. Submit with Ctrl+D or Tab→Enter.',
        );

        if ($bio) {
            $lines = substr_count($bio, "\n") + 1;
            info("Nice bio! ({$lines} lines)");
        } else {
            note('No bio provided — that is okay!');
        }
    }

    // ─────────────────────────────────────────────
    // 3. NUMBER — Numeric input
    // ─────────────────────────────────────────────
    private function demoNumber(): void
    {
        info('── NUMBER INPUT ──');

        $age = number(
            label: 'How old are you?',
            placeholder: '25',
            min: 1,
            max: 150,
            step: 1,
            hint: 'Use ↑↓ arrows to adjust, or type directly.',
        );

        info("You are {$age} years old.");
    }

    // ─────────────────────────────────────────────
    // 4. PASSWORD — Masked input
    // ─────────────────────────────────────────────
    private function demoPassword(): void
    {
        info('── PASSWORD INPUT ──');

        $secret = password(
            label: 'Enter a secret password:',
            required: 'A password is required.',
            validate: fn(string $value) => strlen($value) < 4
                ? 'Password must be at least 4 characters.'
                : null,
            hint: 'Input is masked — characters are hidden as you type.',
        );

        info('Password accepted! (length: ' . strlen($secret) . ' chars)');
    }

    // ─────────────────────────────────────────────
    // 5. CONFIRM — Yes/No
    // ─────────────────────────────────────────────
    private function demoConfirm(): void
    {
        info('── CONFIRM ──');

        $agreed = confirm(
            label: 'Do you enjoy using Laravel?',
            default: true,
            yes: 'Absolutely!',
            no: 'Not really',
            hint: 'Use ←→ arrows or type y/n.',
        );

        info($agreed ? 'Great taste!' : 'Give it time, you will love it!');
    }

    // ─────────────────────────────────────────────
    // 6. SELECT — Pick one
    // ─────────────────────────────────────────────
    private function demoSelect(): void
    {
        info('── SELECT ──');

        $framework = select(
            label: 'What is your favorite PHP framework?',
            options: [
                'laravel'  => 'Laravel',
                'symfony'  => 'Symfony',
                'codeigniter' => 'CodeIgniter',
                'slim'     => 'Slim',
                'cakephp'  => 'CakePHP',
            ],
            default: 'laravel',
            hint: 'Use ↑↓ arrows to navigate, Enter to select.',
        );

        info("You selected: {$framework}");
    }

    // ─────────────────────────────────────────────
    // 7. MULTISELECT — Pick many
    // ─────────────────────────────────────────────
    private function demoMultiselect(): void
    {
        info('── MULTISELECT ──');

        $tools = multiselect(
            label: 'Which tools do you use daily?',
            options: [
                'phpstorm' => 'PhpStorm',
                'vscode'   => 'VS Code',
                'terminal' => 'Terminal/CLI',
                'docker'   => 'Docker',
                'git'      => 'Git',
                'redis'    => 'Redis',
            ],
            default: ['terminal', 'git'],
            required: 'Please select at least one tool.',
            hint: 'Space to toggle, Enter to confirm.',
        );

        info('Your tools: ' . implode(', ', $tools));
    }

    // ─────────────────────────────────────────────
    // 8. SUGGEST — Autocomplete input
    // ─────────────────────────────────────────────
    private function demoSuggest(): void
    {
        info('── SUGGEST (Autocomplete) ──');

        $colors = ['Red', 'Orange', 'Yellow', 'Green', 'Blue', 'Indigo', 'Violet',
                    'Crimson', 'Coral', 'Gold', 'Teal', 'Navy', 'Purple', 'Pink'];

        $color = suggest(
            label: 'Pick a color (type to filter):',
            options: fn(string $value) => array_filter(
                $colors,
                fn($c) => str_contains(strtolower($c), strtolower($value))
            ),
            placeholder: 'Start typing a color...',
            hint: 'You can also type a custom color not in the list.',
        );

        info("You chose: {$color}");
    }

    // ─────────────────────────────────────────────
    // 9. SEARCH — Dynamic search
    // ─────────────────────────────────────────────
    private function demoSearch(): void
    {
        info('── SEARCH ──');

        $countries = [
            'us' => 'United States', 'uk' => 'United Kingdom', 'ca' => 'Canada',
            'au' => 'Australia', 'de' => 'Germany', 'fr' => 'France',
            'jp' => 'Japan', 'br' => 'Brazil', 'in' => 'India',
            'bd' => 'Bangladesh', 'pk' => 'Pakistan', 'ng' => 'Nigeria',
            'mx' => 'Mexico', 'kr' => 'South Korea', 'it' => 'Italy',
        ];

        $country = search(
            label: 'Search for a country:',
            options: fn(string $value) => array_filter(
                $countries,
                fn($name) => str_contains(strtolower($name), strtolower($value))
            ),
            placeholder: 'Type to search...',
            hint: 'Unlike suggest, you MUST pick from the results.',
        );

        info("Selected: {$countries[$country]} ({$country})");
    }

    // ─────────────────────────────────────────────
    // 10. MULTISEARCH — Search + pick multiple
    // ─────────────────────────────────────────────
    private function demoMultisearch(): void
    {
        info('── MULTISEARCH ──');

        $packages = [
            'sanctum'    => 'Laravel Sanctum',
            'horizon'    => 'Laravel Horizon',
            'telescope'  => 'Laravel Telescope',
            'cashier'    => 'Laravel Cashier',
            'socialite'  => 'Laravel Socialite',
            'scout'      => 'Laravel Scout',
            'dusk'       => 'Laravel Dusk',
            'breeze'     => 'Laravel Breeze',
            'jetstream'  => 'Laravel Jetstream',
            'pint'       => 'Laravel Pint',
            'sail'       => 'Laravel Sail',
            'prompts'    => 'Laravel Prompts',
        ];

        $selected = multisearch(
            label: 'Search & select Laravel packages:',
            options: fn(string $value) => array_filter(
                $packages,
                fn($name) => str_contains(strtolower($name), strtolower($value))
            ),
            placeholder: 'Type to search packages...',
            required: 'Select at least one package.',
            hint: 'Search, then Space to toggle, Enter when done.',
        );

        info('Selected packages: ' . implode(', ', $selected));
    }

    // ─────────────────────────────────────────────
    // 11. PAUSE — Wait for user
    // ─────────────────────────────────────────────
    private function demoPause(): void
    {
        info('── PAUSE ──');
        pause('Press Enter to continue...');
        info('Resumed! Pause is great for step-by-step wizards.');
    }

    // ─────────────────────────────────────────────
    // 12. TABLE — Formatted data display
    // ─────────────────────────────────────────────
    private function demoTable(): void
    {
        info('── TABLE ──');

        table(
            headers: ['Feature', 'Type', 'Since'],
            rows: [
                ['text()', 'Input', 'v0.1.0'],
                ['select()', 'Input', 'v0.1.0'],
                ['spin()', 'Feedback', 'v0.1.0'],
                ['progress()', 'Feedback', 'v0.1.0'],
                ['table()', 'Display', 'v0.1.0'],
                ['search()', 'Input', 'v0.1.0'],
                ['task()', 'Feedback', 'v0.3.15'],
                ['stream()', 'Feedback', 'v0.3.15'],
                ['number()', 'Input', 'v0.3.0'],
            ],
        );
    }

    // ─────────────────────────────────────────────
    // 13. SPIN — Loading spinner
    // ─────────────────────────────────────────────
    private function demoSpin(): void
    {
        info('── SPIN (Loading Spinner) ──');

        $result = spin(
            message: 'Fetching data from the universe...',
            callback: function () {
                sleep(3); // Simulate a slow operation
                return ['status' => 'success', 'planets' => 8];
            },
        );

        info("Done! Found {$result['planets']} planets.");
    }

    // ─────────────────────────────────────────────
    // 14. PROGRESS — Progress bar
    // ─────────────────────────────────────────────
    private function demoProgress(): void
    {
        info('── PROGRESS BAR ──');

        $files = ['config.php', 'routes.php', 'models.php', 'views.php', 'tests.php',
                  'migrations.php', 'seeders.php', 'middleware.php', 'controllers.php', 'services.php'];

        $results = progress(
            label: 'Processing files...',
            steps: $files,
            callback: function (string $file) {
                usleep(400_000); // Simulate work per file
                return strtoupper($file);
            },
            hint: 'This may take a moment.',
        );

        info('Processed ' . count($results) . ' files.');
    }

    // ─────────────────────────────────────────────
    // 15. TASK — NEW in v0.3.15!
    // ─────────────────────────────────────────────
    private function demoTask(): void
    {
        info('── TASK (NEW in v0.3.15) ──');
        note('task() runs long processes with live-updating spinner, scrolling logs, and sticky status messages.');

        // Simple task — label updates as it progresses
        task(
            label: 'Installing dependencies',
            callback: function (Logger $logger) {
                sleep(1);
                $logger->label('Resolving packages...');
                sleep(1);
                $logger->label('Downloading packages...');
                sleep(1);
                $logger->label('Installing dependencies');
                $logger->success('Dependencies installed.');
            },
        );

        // Task with scrolling log output
        task(
            label: 'Running database migrations',
            callback: function (Logger $logger) {
                $migrations = [
                    'create_users_table',
                    'create_password_resets_table',
                    'create_posts_table',
                    'create_comments_table',
                    'create_tags_table',
                ];

                foreach ($migrations as $migration) {
                    $logger->line("Migrating: {$migration}");
                    usleep(600_000);
                    $logger->line("Migrated:  {$migration}");
                }
                $logger->success('All migrations complete.');
            },
        );

        // Task that completes with a warning
        task(
            label: 'Checking environment',
            callback: function (Logger $logger) {
                sleep(1);
                $logger->warning('APP_DEBUG is true — not recommended for production.');
            },
        );

        // Task that fails gracefully
        task(
            label: 'Connecting to external API',
            callback: function (Logger $logger) {
                sleep(1);
                $logger->label('Retrying connection...');
                sleep(1);
                $logger->error('Could not reach api.example.com (timeout).');
            },
        );

        info('Task demo complete! Notice how success/warning/error messages stick around.');
    }

    // ─────────────────────────────────────────────
    // 16. MESSAGES — info, warning, error, alert, note
    // ─────────────────────────────────────────────
    private function demoMessages(): void
    {
        info('── MESSAGE TYPES ──');

        info('This is an info() message — neutral information.');
        note('This is a note() message — subtle context.');
        warning('This is a warning() message — something to watch out for.');
        error('This is an error() message — something went wrong.');
        alert('This is an alert() message — important notice!');
    }

    // ─────────────────────────────────────────────
    // 17. INTRO & OUTRO — Bookend your CLI
    // ─────────────────────────────────────────────
    private function demoIntrooutro(): void
    {
        intro('  Welcome to the Laravel Prompts Demo!  ');
        note('intro() and outro() bookend your CLI experience with styled banners.');
        outro('  That is how intro/outro work!  ');
    }
}
