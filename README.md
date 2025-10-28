# Laravel Service Contracts

A lightweight Laravel package providing service interfaces following SOLID principles (specifically Interface Segregation and Dependency Inversion principles).

## Features

- **Artisan Command**: `php artisan make:service` to generate service/interface pairs
- **Service Interface**: Marker interface for service classes
- **Auto-Registration**: Automatically discovers and registers service bindings
- **SOLID Principles**: Built following OOP best practices
- **Type Safety**: Full PHP 8.1+ type declarations
- **Zero Dependencies**: Minimal, focused implementation

## Installation

### As a Local Package

Since this is a local package, add it to your main `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "./packages/born-mt/laravel-service-contracts"
        }
    ],
    "require": {
        "born-mt/laravel-service-contracts": "@dev"
    }
}
```

Then run:

```bash
composer update born-mt/laravel-service-contracts
```

### Publish Configuration (Optional)

```bash
php artisan vendor:publish --tag=service-contracts-config
```

## Quick Start

### Using the Artisan Command (Recommended)

The easiest way to create a service is using the artisan command:

```bash
php artisan make:service User
```

This will create:
- `app/Interfaces/UserServiceInterface.php`
- `app/Services/UserService.php`

The service will be automatically registered and ready to use!

### Command Options

```bash
# Create a service with custom name
php artisan make:service Payment

# Create a service in a module/subdirectory
php artisan make:service Login --module=Auth

# Overwrite existing files
php artisan make:service User --force
```

## Usage

### 1. Create a Service Interface

**Option A: Using the command (recommended)**
```bash
php artisan make:service User
```

**Option B: Manually** - Create your service interface in `app/Interfaces`:

```php
<?php

namespace App\Interfaces;

use BornMT\ServiceContracts\Interfaces\ServiceInterface;
use App\Models\User;

interface UserServiceInterface extends ServiceInterface
{
    public function findByEmail(string $email): ?User;
    public function activateUser(int $id): bool;
    public function sendWelcomeEmail(User $user): void;
}
```

### 2. Create a Service Implementation

Create your service implementation in `app/Services`:

```php
<?php

namespace App\Services;

use App\Interfaces\UserServiceInterface;
use App\Models\User;

class UserService implements UserServiceInterface
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function activateUser(int $id): bool
    {
        $user = User::findOrFail($id);
        return $user->update(['is_active' => true]);
    }

    public function sendWelcomeEmail(User $user): void
    {
        // Send welcome email logic
    }
}
```

### 3. Use Dependency Injection in Controllers

The service will be automatically bound by the package:

```php
<?php

namespace App\Http\Controllers;

use App\Interfaces\UserServiceInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserServiceInterface $userService
    ) {}

    public function activate(int $id)
    {
        $this->userService->activateUser($id);

        return response()->json(['message' => 'User activated']);
    }

    public function findByEmail(Request $request)
    {
        $user = $this->userService->findByEmail($request->email);

        return response()->json($user);
    }
}
```

## Auto-Discovery

The package **automatically discovers and registers** service interfaces if:

1. The interface is in `app/Interfaces` directory
2. The service class is in `app/Services` directory
3. The naming follows the pattern: `{Name}Service` and `{Name}ServiceInterface`

### Example Directory Structure

```
app/
├── Interfaces/
│   ├── UserServiceInterface.php
│   ├── PostServiceInterface.php
│   └── OrderServiceInterface.php
└── Services/
    ├── UserService.php
    ├── PostService.php
    └── OrderService.php
```

These will be **automatically bound** - no manual registration needed!

### Modular/Nested Directory Structure

The package supports organizing services by domain or module:

```
app/
├── Interfaces/
│   ├── Auth/
│   │   ├── LoginServiceInterface.php
│   │   └── RegisterServiceInterface.php
│   ├── Payment/
│   │   ├── StripeServiceInterface.php
│   │   └── PaypalServiceInterface.php
│   └── Notification/
│       ├── EmailServiceInterface.php
│       └── SmsServiceInterface.php
└── Services/
    ├── Auth/
    │   ├── LoginService.php
    │   └── RegisterService.php
    ├── Payment/
    │   ├── StripeService.php
    │   └── PaypalService.php
    └── Notification/
        ├── EmailService.php
        └── SmsService.php
```

Create modular services using the `--module` option:

```bash
php artisan make:service Login --module=Auth
php artisan make:service Stripe --module=Payment
php artisan make:service Email --module=Notification
```

Nested modules work recursively and are auto-discovered!

### Disable Auto-Discovery

In `config/service-contracts.php`:

```php
'auto_discover' => false,
```

### Manual Registration

In `config/service-contracts.php`:

```php
'services' => [
    \App\Interfaces\UserServiceInterface::class => \App\Services\UserService::class,
    \App\Interfaces\PostServiceInterface::class => \App\Services\PostService::class,
],
```

## More Examples

### Email Service Example

```php
// app/Interfaces/EmailServiceInterface.php
interface EmailServiceInterface extends ServiceInterface
{
    public function send(string $to, string $subject, string $body): void;
    public function sendTemplate(string $to, string $template, array $data): void;
}

// app/Services/EmailService.php
class EmailService implements EmailServiceInterface
{
    public function send(string $to, string $subject, string $body): void
    {
        Mail::raw($body, function ($message) use ($to, $subject) {
            $message->to($to)->subject($subject);
        });
    }

    public function sendTemplate(string $to, string $template, array $data): void
    {
        Mail::send($template, $data, function ($message) use ($to) {
            $message->to($to);
        });
    }
}
```

### Payment Service Example

```php
// app/Interfaces/PaymentServiceInterface.php
interface PaymentServiceInterface extends ServiceInterface
{
    public function charge(int $amount, string $token): bool;
    public function refund(string $chargeId): bool;
}

// app/Services/PaymentService.php
class PaymentService implements PaymentServiceInterface
{
    public function charge(int $amount, string $token): bool
    {
        // Payment processing logic
        return true;
    }

    public function refund(string $chargeId): bool
    {
        // Refund logic
        return true;
    }
}
```

### Modular Auth Service Example

Create with: `php artisan make:service Login --module=Auth`

```php
// app/Interfaces/Auth/LoginServiceInterface.php
namespace App\Interfaces\Auth;

use BornMT\ServiceContracts\Interfaces\ServiceInterface;
use App\Models\User;

interface LoginServiceInterface extends ServiceInterface
{
    public function authenticate(string $email, string $password): ?User;
    public function logout(User $user): void;
}

// app/Services/Auth/LoginService.php
namespace App\Services\Auth;

use App\Interfaces\Auth\LoginServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginService implements LoginServiceInterface
{
    public function authenticate(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }

    public function logout(User $user): void
    {
        // Logout logic
    }
}

// Use in controller
use App\Interfaces\Auth\LoginServiceInterface;

class AuthController extends Controller
{
    public function __construct(
        protected LoginServiceInterface $loginService
    ) {}

    public function login(Request $request)
    {
        $user = $this->loginService->authenticate(
            $request->email,
            $request->password
        );

        // ...
    }
}
```

## Testing

You can easily mock services in tests:

```php
use App\Interfaces\UserServiceInterface;
use Mockery;

public function test_user_activation()
{
    $mockService = Mockery::mock(UserServiceInterface::class);
    $mockService->shouldReceive('activateUser')
        ->once()
        ->with(1)
        ->andReturn(true);

    $this->app->instance(UserServiceInterface::class, $mockService);

    $response = $this->post('/users/1/activate');

    $response->assertOk();
}
```

## Benefits

### Following SOLID Principles

1. **Single Responsibility**: Each service handles specific business logic
2. **Open/Closed**: Extend functionality without modifying base classes
3. **Liskov Substitution**: Services can be substituted with their interfaces
4. **Interface Segregation**: Clean, focused interfaces with only needed methods
5. **Dependency Inversion**: Depend on abstractions (interfaces), not concretions

### Code Maintainability

- Consistent service layer across application
- Easy to test with mocking
- Clear separation of concerns
- Type-safe operations
- Decoupled architecture

### Team Development

- Standard patterns for all developers
- Clear interfaces define expected behavior
- Easy to onboard new team members
- Predictable code structure

## Requirements

- PHP 8.1 or higher
- Laravel 10.x, 11.x, or 12.x

## License

MIT License

## Author

Born MT
