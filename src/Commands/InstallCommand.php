<?php

namespace DiegoCopat\LaravelRealtimeStarter\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'realtime:install
                            {--composer=global : Absolute path to the Composer binary which should be used}
                            {--jetstream : Install Laravel Jetstream}
                            {--reverb : Install Laravel Reverb}
                            {--pest : Install Pest for testing}
                            {--ssr : Install Inertia SSR}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install Laravel Realtime Starter package';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Installing Laravel Realtime Starter...');
        $this->newLine();

        // 1. Pubblica configurazione
        $this->publishConfiguration();

        // 2. Crea struttura directories
        $this->createDirectories();

        // 3. Installa Jetstream se richiesto
        if ($this->option('jetstream') || $this->confirm('Install Laravel Jetstream?', true)) {
            $this->installJetstream();
        }

        // 4. Installa Reverb se richiesto
        if ($this->option('reverb') || $this->confirm('Install Laravel Reverb?', true)) {
            $this->installReverb();
        }

        // 5. Installa Pest se richiesto
        if ($this->option('pest') && $this->confirm('Install Pest for testing?', false)) {
            $this->installPest();
        }

        // 6. Pubblica assets e componenti
        $this->publishAssets();

        // 7. Configura Tailwind con brand colors
        $this->configureTailwind();

        // 8. Pubblica stubs per architettura
        $this->publishStubs();

        // 9. Aggiorna .env
        $this->updateEnvironment();

        // 10. Run migrations
        if ($this->confirm('Run migrations now?', true)) {
            $this->call('migrate');
        }

        $this->newLine();
        $this->info('✅ Laravel Realtime Starter installed successfully!');
        $this->newLine();

        $this->displayNextSteps();

        return self::SUCCESS;
    }

    /**
     * Pubblica la configurazione
     */
    protected function publishConfiguration(): void
    {
        $this->info('📦 Publishing configuration...');

        $this->callSilent('vendor:publish', [
            '--tag' => 'realtime-starter-config',
            '--force' => true,
        ]);

        $this->line('   ✓ Configuration published');
    }

    /**
     * Crea le directory necessarie
     */
    protected function createDirectories(): void
    {
        $this->info('📁 Creating directories...');

        $directories = [
            app_path('Services'),
            app_path('Repositories'),
            app_path('Http/Requests'),
            resource_path('js/Components/UI'),
            resource_path('js/Composables'),
            resource_path('js/Layouts'),
        ];

        foreach ($directories as $directory) {
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
                $this->line("   ✓ Created: {$directory}");
            }
        }
    }

    /**
     * Installa Laravel Jetstream
     */
    protected function installJetstream(): void
    {
        $this->info('🎨 Installing Laravel Jetstream...');

        // Require Jetstream
        $this->requireComposerPackages(['laravel/jetstream:^5.0']);

        // Verifica che il comando sia disponibile
        $this->newLine();
        $this->info('   Installing Jetstream stack...');

        // Costruisci il comando jetstream:install
        $command = 'php artisan jetstream:install inertia --api --verification';

        if ($this->option('pest')) {
            $command .= ' --pest';
        }

        if ($this->option('ssr')) {
            $command .= ' --ssr';
        }

        // Esegui il comando direttamente con exec
        passthru($command, $exitCode);

        if ($exitCode !== 0) {
            $this->error('   ✗ Jetstream installation failed');
            exit(1);
        }

        $this->line('   ✓ Jetstream installed');
    }

    /**
     * Installa Laravel Reverb
     */
    protected function installReverb(): void
    {
        $this->info('📡 Installing Laravel Reverb...');

        // Require Reverb
        $this->requireComposerPackages(['laravel/reverb:^1.0']);

        // Installa Reverb
        $this->newLine();
        $this->info('   Installing Reverb configuration...');

        passthru('php artisan reverb:install --no-interaction', $exitCode);

        if ($exitCode !== 0) {
            $this->error('   ✗ Reverb installation failed');
            exit(1);
        }

        $this->line('   ✓ Reverb installed');
    }

    /**
     * Installa Pest
     */
    protected function installPest(): void
    {
        $this->info('🧪 Installing Pest...');

        $this->requireComposerPackages(
            ['pestphp/pest:^3.0', 'pestphp/pest-plugin-laravel:^3.0'],
            true
        );

        $this->newLine();
        $this->info('   Installing Pest configuration...');

        passthru('php artisan pest:install', $exitCode);

        if ($exitCode !== 0) {
            $this->warn('   ⚠ Pest installation had issues (this is normal if already configured)');
        } else {
            $this->line('   ✓ Pest installed');
        }
    }

    /**
     * Pubblica assets e componenti
     */
    protected function publishAssets(): void
    {
        $this->info('🎨 Publishing assets...');

        $this->callSilent('vendor:publish', [
            '--tag' => 'realtime-starter-assets',
            '--force' => true,
        ]);

        $this->line('   ✓ Assets published');
    }

    /**
     * Configura Tailwind con brand colors
     */
    protected function configureTailwind(): void
    {
        $this->info('🎨 Configuring Tailwind CSS...');

        $tailwindConfig = base_path('tailwind.config.js');

        if (File::exists($tailwindConfig)) {
            $content = File::get($tailwindConfig);

            // Aggiungi brand colors
            $colorsConfig = <<<'JS'
        colors: {
          primary: {
            50: '#eff6ff',
            100: '#dbeafe',
            200: '#bfdbfe',
            300: '#93c5fd',
            400: '#60a5fa',
            500: '#3b82f6',
            600: '#2563eb',
            700: '#1d4ed8',
            800: '#1e40af',
            900: '#1e3a8a',
            950: '#172554',
          },
          secondary: {
            50: '#f0fdfa',
            100: '#ccfbf1',
            200: '#99f6e4',
            300: '#5eead4',
            400: '#2dd4bf',
            500: '#14b8a6',
            600: '#0d9488',
            700: '#0f766e',
            800: '#115e59',
            900: '#134e4a',
            950: '#042f2e',
          },
        },
JS;

            // Inserisci colors config
            $content = preg_replace(
                '/theme:\s*{/',
                "theme: {\n    extend: {\n{$colorsConfig}\n    },",
                $content
            );

            File::put($tailwindConfig, $content);

            $this->line('   ✓ Tailwind configured with brand colors');
        }
    }

    /**
     * Pubblica stubs
     */
    protected function publishStubs(): void
    {
        $this->info('📝 Publishing stubs...');

        $this->callSilent('vendor:publish', [
            '--tag' => 'realtime-starter-stubs',
            '--force' => true,
        ]);

        $this->line('   ✓ Stubs published');
    }

    /**
     * Aggiorna .env
     */
    protected function updateEnvironment(): void
    {
        $this->info('⚙️  Updating environment...');

        $envPath = base_path('.env');

        if (File::exists($envPath)) {
            $env = File::get($envPath);

            // Aggiungi configurazioni se non esistono
            $additions = [];

            if (!str_contains($env, 'BROADCAST_CONNECTION')) {
                $additions[] = "\n# Broadcasting\nBROADCAST_CONNECTION=reverb\n";
            }

            if (count($additions) > 0) {
                File::append($envPath, implode('', $additions));
                $this->line('   ✓ Environment updated');
            }
        }
    }

    /**
     * Mostra i prossimi passi
     */
    protected function displayNextSteps(): void
    {
        $this->info('📚 Next Steps:');
        $this->line('');
        $this->line('   1. Configure your .env file');
        $this->line('   2. Run: npm install && npm run dev');
        $this->line('   3. Start Reverb: php artisan reverb:start');
        $this->line('   4. Create features: php artisan realtime:make:feature');
        $this->line('   5. Generate CRUD: php artisan realtime:make:crud');
        $this->line('');
        $this->line('   📖 Documentation: https://github.com/diegocopat/laravel-realtime-starter');
    }

    /**
     * Installa pacchetti Composer
     */
    protected function requireComposerPackages(array $packages, bool $dev = false): void
    {
        $composer = $this->option('composer');

        if ($composer !== 'global') {
            $command = [$composer, 'require'];
        } else {
            $command = ['composer', 'require'];
        }

        if ($dev) {
            $command[] = '--dev';
        }

        $command = array_merge($command, $packages);

        $result = Process::forever()->run(implode(' ', $command), function (string $type, string $output) {
            $this->output->write($output);
        });

        if (!$result->successful()) {
            $this->error('Failed to install packages');
            exit(1);
        }
    }
}