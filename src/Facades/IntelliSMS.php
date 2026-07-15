<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms\Facades;

use Illuminate\Support\Facades\Facade;
use ZanySoft\LaravelIntelliSms\IntelliSmsService;
use ZanySoft\LaravelIntelliSms\Messages\IntelliSmsMessage;

/**
 * @method static IntelliSmsService make(string|IntelliSmsMessage $message)
 * @method static IntelliSmsService from(string $from)
 * @method static IntelliSmsService to(string|array $to)
 * @method static IntelliSmsService content(string $message)
 * @method static IntelliSmsService send()
 * @method static IntelliSmsService balance()
 */
class IntelliSMS extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'intellisms';
    }
}
