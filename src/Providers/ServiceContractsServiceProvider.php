<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Providers;

use BornMT\ServiceContracts\Console\Commands\MakeServiceCommand;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

/**
 * Service Contracts Service Provider
 *
 * Automatically registers service contracts and their implementations
 * following the Interface Segregation and Dependency Inversion principles (SOLID).
 */
class ServiceContractsServiceProvider extends ServiceProvider
{
    /**
     * Register any application services
     *
     * @return void
     */
    public function register(): void
    {
        // Merge package config
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/service-contracts.php',
            'service-contracts'
        );

        // Auto-register services from config
        $this->registerServices();
    }

    /**
     * Bootstrap any application services
     *
     * @return void
     */
    public function boot(): void
    {
        // Publish config
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/service-contracts.php' => config_path('service-contracts.php'),
            ], 'service-contracts-config');

            // Register commands
            $this->commands([
                MakeServiceCommand::class,
            ]);
        }
    }

    /**
     * Register services from configuration
     *
     * @return void
     */
    protected function registerServices(): void
    {
        $services = config('service-contracts.services', []);

        foreach ($services as $contract => $implementation) {
            $this->app->bind($contract, function ($app) use ($implementation) {
                return $app->make($implementation);
            });
        }

        // Auto-discover and register services if enabled
        if (config('service-contracts.auto_discover', false)) {
            $this->autoDiscoverServices();
        }
    }

    /**
     * Auto-discover services in the application
     *
     * Scans the app/Services directory recursively and automatically binds
     * service interfaces to their implementations.
     *
     * @return void
     */
    protected function autoDiscoverServices(): void
    {
        $servicesPath = app_path('Services');
        $interfacesPath = app_path('Interfaces');

        if (!is_dir($servicesPath) || !is_dir($interfacesPath)) {
            return;
        }

        $this->discoverServicesRecursively($servicesPath, '');
    }

    /**
     * Recursively discover services in subdirectories
     *
     * @param string $path
     * @param string $namespace
     * @return void
     */
    protected function discoverServicesRecursively(string $path, string $namespace): void
    {
        $serviceFiles = glob($path . '/*.php');

        foreach ($serviceFiles as $serviceFile) {
            $serviceName = basename($serviceFile, '.php');

            // Skip base/abstract classes
            if (Str::contains($serviceName, ['Base', 'Abstract'])) {
                continue;
            }

            // Build class names with namespace
            $serviceClass = "App\\Services{$namespace}\\{$serviceName}";
            $interfaceName = Str::replace('Service', 'ServiceInterface', $serviceName);
            $interfaceClass = "App\\Interfaces{$namespace}\\{$interfaceName}";

            // Register if both interface and implementation exist
            if (interface_exists($interfaceClass) && class_exists($serviceClass)) {
                $this->app->bind($interfaceClass, $serviceClass);
            }
        }

        // Recursively scan subdirectories
        $subdirectories = glob($path . '/*', GLOB_ONLYDIR);
        foreach ($subdirectories as $subdirectory) {
            $dirName = basename($subdirectory);
            $this->discoverServicesRecursively($subdirectory, $namespace . '\\' . $dirName);
        }
    }

    /**
     * Get the services provided by the provider
     *
     * @return array
     */
    public function provides(): array
    {
        return array_keys(config('service-contracts.services', []));
    }
}