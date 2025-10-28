# Testing Guide

This document provides comprehensive information about testing the Laravel Service Contracts package.

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Running Tests](#running-tests)
- [Test Structure](#test-structure)
- [Writing Tests](#writing-tests)
- [Code Coverage](#code-coverage)
- [Continuous Integration](#continuous-integration)

## Requirements

- PHP 8.1 or higher
- PHPUnit 10.0 or higher
- Composer

## Installation

Install the development dependencies:

```bash
composer install
```

## Running Tests

### Run All Tests

```bash
composer test
```

Or directly with PHPUnit:

```bash
vendor/bin/phpunit
```

### Run Specific Test File

```bash
vendor/bin/phpunit tests/Unit/MakeServiceCommandTest.php
```

### Run Specific Test Method

```bash
vendor/bin/phpunit --filter test_method_name
```

### Run Tests with Verbose Output

```bash
vendor/bin/phpunit --verbose
```

## Test Structure

The test suite is organized as follows:

```
tests/
├── TestCase.php                          # Base test case
└── Unit/
    ├── MakeServiceCommandTest.php        # Command tests (8 tests)
    ├── ServiceProviderTest.php           # Provider tests (7 tests)
    └── BaseServiceTest.php               # Service tests (5 tests)
```

### Test Statistics

- **Total Tests**: 20
- **Total Assertions**: 43
- **Coverage**: Command, Provider, and Service classes

## Test Coverage

### MakeServiceCommandTest

Tests the `php artisan make:service` command functionality:

| Test | Description |
|------|-------------|
| `it_creates_service_and_contract_files` | Verifies both files are created |
| `it_creates_contract_with_correct_namespace` | Checks namespace and interface structure |
| `it_creates_service_with_correct_namespace` | Validates service class structure |
| `it_removes_service_suffix_from_name` | Ensures no duplicate "Service" suffix |
| `it_fails_when_files_exist_without_force_flag` | Tests file conflict handling |
| `it_overwrites_files_with_force_flag` | Validates --force option |
| `it_creates_directories_if_they_dont_exist` | Tests directory creation |
| `it_converts_name_to_studly_case` | Validates name formatting |

### ServiceProviderTest

Tests the service provider auto-registration functionality:

| Test | Description |
|------|-------------|
| `it_registers_the_make_service_command` | Verifies command registration |
| `it_can_bind_services_when_created` | Tests service binding |
| `it_respects_auto_discover_config` | Validates config options |
| `it_registers_manual_service_bindings_from_config` | Tests manual bindings |
| `it_skips_base_and_abstract_services` | Ensures Base/Abstract classes are skipped |
| `it_only_binds_when_both_contract_and_service_exist` | Validates complete pairs only |
| `config_can_be_published` | Tests config publishing |

### BaseServiceTest

Tests the base service class functionality:

| Test | Description |
|------|-------------|
| `it_implements_service_contract` | Verifies interface implementation |
| `it_can_be_instantiated` | Tests object creation |
| `it_can_be_extended` | Validates inheritance |
| `it_is_abstract` | Confirms abstract class |
| `it_has_empty_constructor` | Tests constructor |

## Writing Tests

### Creating a New Test

1. Create a new test file in the appropriate directory:

```php
<?php

declare(strict_types=1);

namespace BornMT\ServiceContracts\Tests\Unit;

use BornMT\ServiceContracts\Tests\TestCase;

class MyNewTest extends TestCase
{
    /** @test */
    public function it_does_something(): void
    {
        // Arrange
        $expected = 'result';

        // Act
        $actual = someFunction();

        // Assert
        $this->assertEquals($expected, $actual);
    }
}
```

2. Run your test:

```bash
vendor/bin/phpunit tests/Unit/MyNewTest.php
```

### Testing Best Practices

1. **Use descriptive test names**: `it_creates_service_when_name_is_provided`
2. **Follow AAA pattern**: Arrange, Act, Assert
3. **One assertion per test** (when possible)
4. **Use `@test` annotation** or `test` prefix
5. **Clean up after tests**: Use `tearDown()` for cleanup
6. **Isolate tests**: Each test should be independent

### Example Test Template

```php
/** @test */
public function it_performs_expected_behavior(): void
{
    // Arrange: Setup test data and dependencies
    $input = 'test-input';

    // Act: Execute the code being tested
    $result = $this->someMethod($input);

    // Assert: Verify the outcome
    $this->assertEquals('expected-output', $result);
}
```

## Code Coverage

### Generate HTML Coverage Report

```bash
composer test-coverage
```

This generates an HTML report in the `coverage/` directory.

### View Coverage Report

```bash
open coverage/index.html
```

### Generate Text Coverage Report

```bash
vendor/bin/phpunit --coverage-text
```

### Coverage Requirements

The package aims for:
- **Minimum**: 80% code coverage
- **Target**: 90%+ code coverage
- **Critical paths**: 100% coverage

## Continuous Integration

### GitHub Actions

Example workflow file (`.github/workflows/tests.yml`):

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest

    strategy:
      matrix:
        php: [8.1, 8.2, 8.3]
        laravel: [10.*, 11.*, 12.*]

    steps:
      - uses: actions/checkout@v3

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: ${{ matrix.php }}
          extensions: mbstring, pdo, pdo_sqlite
          coverage: xdebug

      - name: Install Dependencies
        run: composer install --prefer-dist --no-progress

      - name: Run Tests
        run: composer test

      - name: Upload Coverage
        uses: codecov/codecov-action@v3
        with:
          files: ./build/logs/clover.xml
```

## Debugging Tests

### Run Tests with Debug Output

```bash
vendor/bin/phpunit --debug
```

### Stop on Failure

```bash
vendor/bin/phpunit --stop-on-failure
```

### Run Failed Tests Only

```bash
vendor/bin/phpunit --cache-result
```

Then re-run to execute only failed tests.

### Use Dump and Die

```php
/** @test */
public function it_debugs_something(): void
{
    $value = someFunction();

    dump($value); // Output value
    // or
    dd($value); // Dump and die
}
```

## Common Issues

### Issue: Tests Failing Due to File Permissions

**Solution**: Ensure test files have proper permissions:

```bash
chmod -R 755 tests/
```

### Issue: Class Not Found Errors

**Solution**: Regenerate autoload files:

```bash
composer dump-autoload
```

### Issue: Memory Limit Errors

**Solution**: Increase PHP memory limit:

```bash
php -d memory_limit=512M vendor/bin/phpunit
```

### Issue: Slow Tests

**Solution**: Run tests in parallel:

```bash
composer require --dev brianium/paratest
vendor/bin/paratest
```

## Test Data and Fixtures

### Temporary Files

Tests that create files should clean them up:

```php
protected function tearDown(): void
{
    // Clean up test files
    if (File::exists($this->testFile)) {
        File::delete($this->testFile);
    }

    parent::tearDown();
}
```

### Mock Data

Use factories or fixtures for consistent test data:

```php
protected function createTestService(): void
{
    File::put(
        app_path('Services/TestService.php'),
        $this->getServiceStub()
    );
}
```

## Resources

- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [Orchestra Testbench](https://packages.tools/testbench)
- [Laravel Testing](https://laravel.com/docs/testing)
- [Mockery Documentation](http://docs.mockery.io/)

## Contributing

When contributing tests:

1. **Write tests first** (TDD approach preferred)
2. **Ensure all tests pass** before submitting PR
3. **Maintain or improve coverage** percentage
4. **Follow existing test patterns** and conventions
5. **Document complex test scenarios** with comments

## Support

If you encounter issues with tests:

1. Check the [Issues](https://github.com/born-mt/laravel-service-contracts/issues) page
2. Review this documentation thoroughly
3. Ask in the project discussions
4. Contact the maintainers

---

**Last Updated**: October 2025
**Package Version**: 1.0.0
