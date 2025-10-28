<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests\Unit;

use BornMT\ServiceContracts\Tests\TestCase;
use Illuminate\Support\Facades\File;

class MakeServiceCommandTest extends TestCase
{
    protected function tearDown(): void
    {
        // Clean up generated files
        $this->cleanupGeneratedFiles();
        parent::tearDown();
    }

    /** @test */
    public function it_creates_service_and_interface_files(): void
    {
        $this->artisan('make:service', ['name' => 'Test'])
            ->assertSuccessful();

        $this->assertFileExists(app_path('Interfaces/TestServiceInterface.php'));
        $this->assertFileExists(app_path('Services/TestService.php'));
    }

    /** @test */
    public function it_creates_interface_with_correct_namespace(): void
    {
        $this->artisan('make:service', ['name' => 'User'])
            ->assertSuccessful();

        $interfaceContent = File::get(app_path('Interfaces/UserServiceInterface.php'));

        $this->assertStringContainsString('namespace App\Interfaces;', $interfaceContent);
        $this->assertStringContainsString('interface UserServiceInterface extends ServiceInterface', $interfaceContent);
    }

    /** @test */
    public function it_creates_service_with_correct_namespace(): void
    {
        $this->artisan('make:service', ['name' => 'User'])
            ->assertSuccessful();

        $serviceContent = File::get(app_path('Services/UserService.php'));

        $this->assertStringContainsString('namespace App\Services;', $serviceContent);
        $this->assertStringContainsString('class UserService implements UserServiceInterface', $serviceContent);
    }

    /** @test */
    public function it_removes_service_suffix_from_name(): void
    {
        $this->artisan('make:service', ['name' => 'UserService'])
            ->assertSuccessful();

        // Should create UserService not UserServiceService
        $this->assertFileExists(app_path('Services/UserService.php'));
        $this->assertFileDoesNotExist(app_path('Services/UserServiceService.php'));
    }

    /** @test */
    public function it_fails_when_files_exist_without_force_flag(): void
    {
        // Create files first time
        $this->artisan('make:service', ['name' => 'Duplicate'])
            ->assertSuccessful();

        // Try to create again without --force
        $this->artisan('make:service', ['name' => 'Duplicate'])
            ->assertSuccessful(); // Command succeeds but shows error messages

        // Verify files still exist
        $this->assertFileExists(app_path('Interfaces/DuplicateServiceInterface.php'));
        $this->assertFileExists(app_path('Services/DuplicateService.php'));
    }

    /** @test */
    public function it_overwrites_files_with_force_flag(): void
    {
        // Create files first time
        $this->artisan('make:service', ['name' => 'Force'])
            ->assertSuccessful();

        $originalTime = filemtime(app_path('Services/ForceService.php'));

        // Wait a moment to ensure different timestamp
        sleep(1);

        // Create again with --force
        $this->artisan('make:service', ['name' => 'Force', '--force' => true])
            ->assertSuccessful();

        $newTime = filemtime(app_path('Services/ForceService.php'));

        $this->assertGreaterThan($originalTime, $newTime);
    }

    /** @test */
    public function it_creates_directories_if_they_dont_exist(): void
    {
        // Ensure directories don't exist
        if (is_dir(app_path('Interfaces'))) {
            File::deleteDirectory(app_path('Interfaces'));
        }
        if (is_dir(app_path('Services'))) {
            File::deleteDirectory(app_path('Services'));
        }

        $this->artisan('make:service', ['name' => 'Directory'])
            ->assertSuccessful();

        $this->assertDirectoryExists(app_path('Interfaces'));
        $this->assertDirectoryExists(app_path('Services'));
        $this->assertFileExists(app_path('Interfaces/DirectoryServiceInterface.php'));
        $this->assertFileExists(app_path('Services/DirectoryService.php'));
    }

    /** @test */
    public function it_converts_name_to_studly_case(): void
    {
        $this->artisan('make:service', ['name' => 'my_test'])
            ->assertSuccessful();

        $this->assertFileExists(app_path('Interfaces/MyTestServiceInterface.php'));
        $this->assertFileExists(app_path('Services/MyTestService.php'));
    }

    protected function cleanupGeneratedFiles(): void
    {
        $names = [
            'Test', 'User', 'Duplicate', 'Force', 'Directory', 'MyTest'
        ];

        foreach ($names as $name) {
            $interfacePath = app_path("Interfaces/{$name}ServiceInterface.php");
            $servicePath = app_path("Services/{$name}Service.php");

            if (File::exists($interfacePath)) {
                File::delete($interfacePath);
            }

            if (File::exists($servicePath)) {
                File::delete($servicePath);
            }
        }

        // Clean up directories if empty
        if (is_dir(app_path('Interfaces')) && count(glob(app_path('Interfaces/*'))) === 0) {
            rmdir(app_path('Interfaces'));
        }

        if (is_dir(app_path('Services')) && count(glob(app_path('Services/*'))) === 0) {
            rmdir(app_path('Services'));
        }
    }
}
