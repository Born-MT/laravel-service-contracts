<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests\Unit;

use BornMT\ServiceContracts\Interfaces\ServiceInterface;
use BornMT\ServiceContracts\Tests\TestCase;

class ServiceProviderTest extends TestCase
{
    /** @test */
    public function it_registers_the_make_service_command(): void
    {
        $commands = $this->app[\Illuminate\Contracts\Console\Kernel::class]->all();
        $this->assertArrayHasKey('make:service', $commands);
    }

    /** @test */
    public function it_can_bind_services_via_container(): void
    {
        // Bind test service
        $this->app->bind(TestServiceInterface::class, TestService::class);

        // Verify binding exists
        $this->assertTrue($this->app->bound(TestServiceInterface::class));

        // Verify we can resolve it
        $service = $this->app->make(TestServiceInterface::class);
        $this->assertInstanceOf(TestService::class, $service);
        $this->assertEquals('test-result', $service->testMethod());
    }

    /** @test */
    public function it_respects_manual_service_bindings_from_config(): void
    {
        config([
            'service-contracts.services' => [
                TestServiceInterface::class => TestService::class,
            ]
        ]);

        // Manually trigger service registration
        $provider = new \BornMT\ServiceContracts\Providers\ServiceContractsServiceProvider($this->app);
        $reflection = new \ReflectionClass($provider);
        $method = $reflection->getMethod('registerServices');
        $method->setAccessible(true);
        $method->invoke($provider);

        $this->assertTrue($this->app->bound(TestServiceInterface::class));
    }

    /** @test */
    public function it_can_resolve_service_interfaces(): void
    {
        $this->app->bind(TestServiceInterface::class, TestService::class);

        $service = $this->app->make(TestServiceInterface::class);

        $this->assertInstanceOf(ServiceInterface::class, $service);
        $this->assertInstanceOf(TestServiceInterface::class, $service);
    }

    /** @test */
    public function config_can_be_published(): void
    {
        $configPath = config_path('service-contracts.php');

        // Clean up if exists
        if (file_exists($configPath)) {
            unlink($configPath);
        }

        $this->artisan('vendor:publish', [
            '--tag' => 'service-contracts-config',
            '--force' => true
        ])->assertSuccessful();

        $this->assertFileExists($configPath);

        // Clean up
        if (file_exists($configPath)) {
            unlink($configPath);
        }
    }

    /** @test */
    public function service_interface_is_a_marker_interface(): void
    {
        $reflection = new \ReflectionClass(ServiceInterface::class);

        $this->assertTrue($reflection->isInterface());
        $this->assertEmpty($reflection->getMethods());
    }

    /** @test */
    public function services_can_implement_service_interface(): void
    {
        $service = new TestService();

        $this->assertInstanceOf(ServiceInterface::class, $service);
    }
}

// Test Classes
interface TestServiceInterface extends ServiceInterface
{
    public function testMethod(): string;
}

class TestService implements TestServiceInterface
{
    public function testMethod(): string
    {
        return 'test-result';
    }
}
