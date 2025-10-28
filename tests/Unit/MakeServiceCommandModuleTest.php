<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests\Unit;

use BornMT\ServiceContracts\Tests\TestCase;
use Illuminate\Support\Facades\File;

class MakeServiceCommandModuleTest extends TestCase
{
    protected function tearDown(): void
    {
        // Clean up generated files
        $this->cleanupGeneratedFiles();
        parent::tearDown();
    }

    /** @test */
    public function it_creates_service_in_module_directory(): void
    {
        $this->artisan('make:service', ['name' => 'Login', '--module' => 'Auth'])
            ->assertSuccessful();

        $this->assertFileExists(app_path('Interfaces/Auth/LoginServiceInterface.php'));
        $this->assertFileExists(app_path('Services/Auth/LoginService.php'));
    }

    /** @test */
    public function it_creates_interface_with_correct_module_namespace(): void
    {
        $this->artisan('make:service', ['name' => 'Stripe', '--module' => 'Payment'])
            ->assertSuccessful();

        $interfaceContent = File::get(app_path('Interfaces/Payment/StripeServiceInterface.php'));

        $this->assertStringContainsString('namespace App\Interfaces\Payment;', $interfaceContent);
        $this->assertStringContainsString('interface StripeServiceInterface extends ServiceInterface', $interfaceContent);
    }

    /** @test */
    public function it_creates_service_with_correct_module_namespace(): void
    {
        $this->artisan('make:service', ['name' => 'Email', '--module' => 'Notification'])
            ->assertSuccessful();

        $serviceContent = File::get(app_path('Services/Notification/EmailService.php'));

        $this->assertStringContainsString('namespace App\Services\Notification;', $serviceContent);
        $this->assertStringContainsString('use App\Interfaces\Notification\EmailServiceInterface;', $serviceContent);
        $this->assertStringContainsString('class EmailService implements EmailServiceInterface', $serviceContent);
    }

    /** @test */
    public function it_converts_module_name_to_studly_case(): void
    {
        $this->artisan('make:service', ['name' => 'Test', '--module' => 'my_module'])
            ->assertSuccessful();

        $this->assertFileExists(app_path('Interfaces/MyModule/TestServiceInterface.php'));
        $this->assertFileExists(app_path('Services/MyModule/TestService.php'));
    }

    /** @test */
    public function it_creates_nested_module_directories(): void
    {
        $this->artisan('make:service', ['name' => 'Report', '--module' => 'Admin'])
            ->assertSuccessful();

        $this->assertDirectoryExists(app_path('Interfaces/Admin'));
        $this->assertDirectoryExists(app_path('Services/Admin'));
    }

    /** @test */
    public function it_overwrites_module_files_with_force_flag(): void
    {
        // Create files first time
        $this->artisan('make:service', ['name' => 'Force', '--module' => 'Test'])
            ->assertSuccessful();

        $originalTime = filemtime(app_path('Services/Test/ForceService.php'));

        // Wait a moment to ensure different timestamp
        sleep(1);

        // Create again with --force
        $this->artisan('make:service', ['name' => 'Force', '--module' => 'Test', '--force' => true])
            ->assertSuccessful();

        $newTime = filemtime(app_path('Services/Test/ForceService.php'));

        $this->assertGreaterThan($originalTime, $newTime);
    }

    protected function cleanupGeneratedFiles(): void
    {
        $modules = [
            'Auth' => ['Login'],
            'Payment' => ['Stripe'],
            'Notification' => ['Email'],
            'MyModule' => ['Test'],
            'Admin' => ['Report'],
            'Test' => ['Force'],
        ];

        foreach ($modules as $module => $services) {
            foreach ($services as $service) {
                $interfacePath = app_path("Interfaces/{$module}/{$service}ServiceInterface.php");
                $servicePath = app_path("Services/{$module}/{$service}Service.php");

                if (File::exists($interfacePath)) {
                    File::delete($interfacePath);
                }

                if (File::exists($servicePath)) {
                    File::delete($servicePath);
                }
            }

            // Clean up module directories if empty
            $interfaceDir = app_path("Interfaces/{$module}");
            $serviceDir = app_path("Services/{$module}");

            if (is_dir($interfaceDir) && count(glob($interfaceDir . '/*')) === 0) {
                rmdir($interfaceDir);
            }

            if (is_dir($serviceDir) && count(glob($serviceDir . '/*')) === 0) {
                rmdir($serviceDir);
            }
        }
    }
}
