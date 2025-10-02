<?php

namespace DiegoCopat\LaravelRealtimeStarter\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeCrudCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'realtime:make:crud
                            {name : The name of the resource (singular)}
                            {--api : Generate API resources}
                            {--soft-deletes : Add soft deletes support}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate complete CRUD with Controller, Request, Service, Repository, Model, Migration';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name');
        $studlyName = Str::studly($name);
        $pluralName = Str::plural($studlyName);

        $this->info("🚀 Generating CRUD for {$studlyName}...");
        $this->newLine();

        // 1. Model + Migration
        $this->generateModel($studlyName);

        // 2. Repository
        $this->generateRepository($studlyName);

        // 3. Service
        $this->generateService($studlyName);

        // 4. Requests
        $this->generateRequests($studlyName);

        // 5. Controller
        $this->generateController($studlyName);

        // 6. Routes (info)
        $this->displayRouteInfo($studlyName, $pluralName);

        $this->newLine();
        $this->info("✅ CRUD for {$studlyName} generated successfully!");
        $this->newLine();

        return self::SUCCESS;
    }

    /**
     * Genera Model e Migration
     */
    protected function generateModel(string $name): void
    {
        $this->info('📦 Generating Model and Migration...');

        $arguments = [
            'name' => $name,
            '-m' => true,
        ];

        if ($this->option('soft-deletes')) {
            $arguments['--soft-deletes'] = true;
        }

        $this->call('make:model', $arguments);

        $this->line("   ✓ Model and Migration created");
    }

    /**
     * Genera Repository
     */
    protected function generateRepository(string $name): void
    {
        $this->info('📁 Generating Repository...');

        $this->call('realtime:make:repository', [
            'name' => "{$name}Repository",
        ]);

        $this->line("   ✓ Repository created");
    }

    /**
     * Genera Service
     */
    protected function generateService(string $name): void
    {
        $this->info('⚙️  Generating Service...');

        $this->call('realtime:make:service', [
            'name' => "{$name}Service",
        ]);

        $this->line("   ✓ Service created");
    }

    /**
     * Genera Form Requests
     */
    protected function generateRequests(string $name): void
    {
        $this->info('📝 Generating Form Requests...');

        // Store Request
        $this->call('make:request', [
            'name' => "Store{$name}Request",
        ]);

        // Update Request
        $this->call('make:request', [
            'name' => "Update{$name}Request",
        ]);

        $this->line("   ✓ Form Requests created");
    }

    /**
     * Genera Controller
     */
    protected function generateController(string $name): void
    {
        $this->info('🎮 Generating Controller...');

        $options = ['name' => "{$name}Controller", '--resource' => true];

        if ($this->option('api')) {
            $options['--api'] = true;
        }

        $this->call('make:controller', $options);

        $this->line("   ✓ Controller created");
    }

    /**
     * Mostra info sulle routes
     */
    protected function displayRouteInfo(string $singular, string $plural): void
    {
        $this->newLine();
        $this->info('📚 Add these routes to your routes file:');
        $this->newLine();

        $routeName = Str::kebab($plural);
        $controllerName = "{$singular}Controller";

        if ($this->option('api')) {
            $this->line("   // API Routes (routes/api.php)");
            $this->line("   Route::apiResource('{$routeName}', {$controllerName}::class);");
        } else {
            $this->line("   // Web Routes (routes/web.php)");
            $this->line("   Route::resource('{$routeName}', {$controllerName}::class);");
        }

        $this->newLine();
        $this->info('📝 Next steps:');
        $this->line("   1. Update the migration in database/migrations");
        $this->line("   2. Run: php artisan migrate");
        $this->line("   3. Implement validation rules in Form Requests");
        $this->line("   4. Implement business logic in {$singular}Service");
        $this->line("   5. Implement queries in {$singular}Repository");
        $this->line("   6. Update controller methods to use Service");
    }
}