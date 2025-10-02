<?php

namespace DiegoCopat\LaravelRealtimeStarter\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeFeatureCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'realtime:make:feature
                            {name : The name of the feature}
                            {--realtime : Add real-time broadcasting support}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a complete feature with all layers';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));

        $this->info("🚀 Generating feature: {$name}...");
        $this->newLine();

        // 1. Genera CRUD base
        $this->call('realtime:make:crud', [
            'name' => $name,
        ]);

        // 2. Se real-time, genera Event e Listener
        if ($this->option('realtime')) {
            $this->generateRealtimeSupport($name);
        }

        $this->newLine();
        $this->info("✅ Feature {$name} generated successfully!");

        return self::SUCCESS;
    }

    /**
     * Genera supporto real-time
     */
    protected function generateRealtimeSupport(string $name): void
    {
        $this->info('📡 Adding real-time support...');

        // Event
        $this->call('make:event', [
            'name' => "{$name}Created",
        ]);

        $this->call('make:event', [
            'name' => "{$name}Updated",
        ]);

        // Listener
        $this->call('make:listener', [
            'name' => "Broadcast{$name}Created",
            '--event' => "{$name}Created",
        ]);

        $this->line("   ✓ Real-time events and listeners created");
        $this->newLine();
        $this->info("   💡 Remember to implement ShouldBroadcast in your events!");
    }
}