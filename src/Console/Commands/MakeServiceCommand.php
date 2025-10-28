<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeServiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name : The name of the service}
                            {--module= : The module/subdirectory to create the service in}
                            {--force : Overwrite existing files}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class and interface';

    /**
     * The filesystem instance.
     *
     * @var Filesystem
     */
    protected Filesystem $files;

    /**
     * Create a new command instance.
     */
    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->argument('name');
        $module = $this->option('module');

        // Clean the name (remove "Service" suffix if provided)
        $name = Str::studly(str_replace('Service', '', $name));

        $serviceName = $name . 'Service';
        $interfaceName = $name . 'ServiceInterface';

        // Build paths with module support
        $modulePath = $module ? Str::studly($module) . '/' : '';
        $moduleNamespace = $module ? '\\' . Str::studly($module) : '';

        // Create directories if they don't exist
        $this->ensureDirectoriesExist($modulePath);

        // Generate interface
        $interfacePath = app_path("Interfaces/{$modulePath}{$interfaceName}.php");
        if ($this->files->exists($interfacePath) && !$this->option('force')) {
            $this->components->error("Interface [{$interfaceName}] already exists!");
        } else {
            $this->files->put($interfacePath, $this->generateInterface($interfaceName, $moduleNamespace));
            $this->components->info("Interface [{$interfaceName}] created successfully.");
        }

        // Generate service
        $servicePath = app_path("Services/{$modulePath}{$serviceName}.php");
        if ($this->files->exists($servicePath) && !$this->option('force')) {
            $this->components->error("Service [{$serviceName}] already exists!");
        } else {
            $this->files->put($servicePath, $this->generateService($serviceName, $interfaceName, $moduleNamespace));
            $this->components->info("Service [{$serviceName}] created successfully.");
        }

        $this->newLine();
        $this->components->info('Service and interface created! Files:');
        $this->line("  <fg=gray>→</> app/Interfaces/{$modulePath}{$interfaceName}.php");
        $this->line("  <fg=gray>→</> app/Services/{$modulePath}{$serviceName}.php");

        $this->newLine();
        $this->components->info('Next steps:');
        $this->line("  <fg=gray>1.</> Define methods in <fg=yellow>app/Interfaces/{$modulePath}{$interfaceName}.php</>");
        $this->line("  <fg=gray>2.</> Implement methods in <fg=yellow>app/Services/{$modulePath}{$serviceName}.php</>");
        $this->line("  <fg=gray>3.</> Inject <fg=yellow>App\\Interfaces{$moduleNamespace}\\{$interfaceName}</> in your controllers");

        return self::SUCCESS;
    }

    /**
     * Ensure the directories exist.
     */
    protected function ensureDirectoriesExist(string $modulePath = ''): void
    {
        $interfacesPath = app_path('Interfaces/' . $modulePath);
        $servicesPath = app_path('Services/' . $modulePath);

        if (!$this->files->isDirectory($interfacesPath)) {
            $this->files->makeDirectory($interfacesPath, 0755, true);
        }

        if (!$this->files->isDirectory($servicesPath)) {
            $this->files->makeDirectory($servicesPath, 0755, true);
        }
    }

    /**
     * Generate the interface file content.
     */
    protected function generateInterface(string $interfaceName, string $moduleNamespace = ''): string
    {
        return <<<PHP
<?php

declare(strict_types=1);

namespace App\Interfaces{$moduleNamespace};

use BornMT\ServiceContracts\Interfaces\ServiceInterface;

interface {$interfaceName} extends ServiceInterface
{
    //
}

PHP;
    }

    /**
     * Generate the service file content.
     */
    protected function generateService(string $serviceName, string $interfaceName, string $moduleNamespace = ''): string
    {
        return <<<PHP
<?php

declare(strict_types=1);

namespace App\Services{$moduleNamespace};

use App\Interfaces{$moduleNamespace}\\{$interfaceName};

class {$serviceName} implements {$interfaceName}
{
    /**
     * {$serviceName} constructor
     */
    public function __construct()
    {
        //
    }
}

PHP;
    }
}
