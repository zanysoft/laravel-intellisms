# Laravel IntelliSMS Package

[![Software License][ico-license]](LICENSE)
[![Latest Version on Packagist][ico-version]][link-packagist]
[![Total Downloads][ico-downloads]][link-downloads]

A Laravel notification channel for sending SMS messages using the [IntelliSMS API](https://www.intellisms.co.uk/sms-gateway/php-sdk/).

## Features

- **Laravel Notifications Integration** - Seamless integration with Laravel's notification system
- **Multiple Recipients** - Send SMS to single or multiple phone numbers
- **Customizable Sender ID** - Set custom "from" identifier for your messages
- **Balance Checking** - Check your IntelliSMS account balance
- **Error Handling** - Comprehensive exception handling with provider responses
- **Configuration** - Easy environment-based configuration

## Installation

**Install the package using Composer**

```bash
composer require zanysoft/laravel-intellisms
```

**Register the Service Provider**

The package is auto-discovered by Laravel, but you can manually register it in `bootstrap/providers.php`:

```php
'providers' => [
    \IntelliSms\LaravelIntelliSms\IntelliSmsServiceProvider::class,
],
```
**Publish the configuration file**

```bash
php artisan vendor:publish --tag=intellisms-config
```

**Configuration**

Add the following environment variables to your .env file:
```
INTELLISMS_ACCESS_KEY=your_access_key_here
INTELLISMS_SECRET_KEY=your_secret_key_here
INTELLISMS_FROM=YourSenderID
```

## Usage

### Using Notifications
Create a notification that sends SMS using the IntelliSMS channel:
```
php artisan make:notification SendSmsNotification
```

In your notification class:
```php
<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use ZanySoft\LaravelIntelliSms\Messages\IntelliSmsMessage;

class SendSmsNotification extends Notification
{
    public function via($notifiable)
    {
        return ['intellisms'];
    }

    public function toIntelliSms($notifiable)
    {
        return IntelliSmsMessage::create('Hello, this is your SMS message!')
            ->from('MySenderID')
            ->to($notifiable->phone_number);
    }
}
```

#### Sending Notifications

```php
use App\Notifications\SendSmsNotification;

$user->notify(new SendSmsNotification());

```

####  Model Setup

On your notifiable model, add the `routeNotificationForIntelliSms()` method:
```php
public function routeNotificationForIntelliSms($notification)
{
    return $this->phone;
}
```

### Sending Direct SMS

Facade usage for sending SMS:

```php
use ZanySoft\LaravelIntelliSms\Facades\IntelliSms;

// Send SMS
$response = IntelliSms::make('Hello, World!')
                ->to('27123456789') // Single number or array of numbers
                ->from('MyApp') // from is optional, uses config if not provided
                ->send();

// Check balance
$balance = IntelliSms::make()->balance();

```

### Exception

Handle SMS sending errors:
```php
use ZanySoft\LaravelIntelliSms\Exceptions\IntelliSmsException;

try {
    IntelliSms::make('Hello, World!')
        ->to('27123456789') // Single number or array of numbers
        ->send();
} catch (IntelliSmsException $e) {
    $message = $e->getMessage(); // Error message
    $response = $e->response(); // Full provider response array
    
    Log::error('SMS sending failed', [
        'error' => $message,
        'response' => $response,
    ]);
}
```

## Contact

If you discover any issues, please contact me [zanysoft.us@gmail.com][email-me] instead of using the issue tracker.

## License

This package is open-sourced software licensed under the **MIT License**. See the [LICENSE](LICENSE) file for details.


[ico-version]: https://img.shields.io/packagist/v/zanysoft/laravel-intellisms.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-scrutinizer]: https://img.shields.io/scrutinizer/coverage/g/zanysoft/MailTracker.svg?style=flat-square
[ico-code-quality]: https://img.shields.io/scrutinizer/g/zanysoft/MailTracker.svg?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zanysoft/laravel-intellisms.svg?style=flat-square

[link-downloads]: https://packagist.org/packages/zanysoft/laravel-intellisms
[link-packagist]: https://packagist.org/packages/zanysoft/laravel-intellisms
[link-author]: https://github.com/zanysoft
[email-me]: mailto:zanysoft.us@gmail.com
