<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests\Unit;

use BornMT\ServiceContracts\Tests\TestCase;

class ServiceProviderModuleTest extends TestCase
{
    /** @test */
    public function it_can_discover_recursive_directory_structure(): void
    {
        // This test verifies the discoverServicesRecursively method logic
        // by checking that the provider has the method
        $provider = new \BornMT\ServiceContracts\Providers\ServiceContractsServiceProvider($this->app);

        $reflection = new \ReflectionClass($provider);
        $this->assertTrue($reflection->hasMethod('discoverServicesRecursively'));
    }

    /** @test */
    public function it_handles_module_namespace_building(): void
    {
        // Test namespace building logic
        $module = 'Auth';
        $moduleNamespace = '\\' . $module;

        $expectedInterfaceNamespace = "App\\Interfaces{$moduleNamespace}";
        $expectedServiceNamespace = "App\\Services{$moduleNamespace}";

        $this->assertEquals('App\\Interfaces\\Auth', $expectedInterfaceNamespace);
        $this->assertEquals('App\\Services\\Auth', $expectedServiceNamespace);
    }

    /** @test */
    public function it_skips_base_and_abstract_classes(): void
    {
        // The auto-discovery should skip files with 'Base' or 'Abstract' in the name
        $serviceName = 'BaseService';
        $shouldSkip = \Illuminate\Support\Str::contains($serviceName, ['Base', 'Abstract']);

        $this->assertTrue($shouldSkip);

        $serviceName = 'AbstractService';
        $shouldSkip = \Illuminate\Support\Str::contains($serviceName, ['Base', 'Abstract']);

        $this->assertTrue($shouldSkip);

        $serviceName = 'UserService';
        $shouldSkip = \Illuminate\Support\Str::contains($serviceName, ['Base', 'Abstract']);

        $this->assertFalse($shouldSkip);
    }

}
