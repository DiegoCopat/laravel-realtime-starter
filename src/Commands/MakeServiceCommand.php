<?php

namespace DiegoCopat\LaravelRealtimeStarter\Commands;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputOption;

class MakeServiceCommand extends GeneratorCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'realtime:make:service';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Service class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Service';

    /**
     * Get the stub file for the generator.
     */
    protected function getStub(): string
    {
        return $this->resolveStubPath('/stubs/service.stub');
    }

    /**
     * Resolve the fully-qualified path to the stub.
     */
    protected function resolveStubPath(string $stub): string
    {
        return file_exists($customPath = base_path(trim($stub, '/')))
            ? $customPath
            : __DIR__.$stub;
    }

    /**
     * Get the default namespace for the class.
     */
    protected function getDefaultNamespace($rootNamespace): string
    {
        return $rootNamespace.'\Services';
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            ['repository', 'r', InputOption::VALUE_NONE, 'Create a repository for this service'],
        ];
    }

    /**
     * Build the class with the given name.
     */
    protected function buildClass($name): string
    {
        $stub = parent::buildClass($name);

        $model = str_replace('Service', '', class_basename($name));
        $modelVariable = lcfirst($model);

        $replacements = [
            '{{ model }}' => $model,
            '{{model}}' => $model,
            '{{ modelVariable }}' => $modelVariable,
            '{{modelVariable}}' => $modelVariable,
        ];

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $stub
        );
    }

    /**
     * Execute the console command.
     */
    public function handle(): ?int
    {
        parent::handle();

        // Se richiesto, crea anche il repository
        if ($this->option('repository')) {
            $this->call('realtime:make:repository', [
                'name' => str_replace('Service', 'Repository', $this->getNameInput()),
            ]);
        }

        return self::SUCCESS;
    }
}