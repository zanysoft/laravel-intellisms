<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms;

use Illuminate\Notifications\Notification;
use ZanySoft\LaravelIntelliSms\Exceptions\IntelliSmsException;
use ZanySoft\LaravelIntelliSms\Facades\IntelliSMS;
use ZanySoft\LaravelIntelliSms\Messages\IntelliSmsMessage;
use NotificationChannels\Twilio\Exceptions\CouldNotSendNotification;

class IntelliSmsChannel
{
    public function send($notifiable, $notification)
    {
        if (! method_exists($notification, 'toIntelliSms')) {
            return;
        }

        $message = $this->getMessage($notifiable, $notification);

        if (! $message->to) {
            $message->to($this->getTo($notifiable, $notification));
        }

        $sms = IntelliSMS::make($message);

        return $sms->send();
    }

    /**
     * Get the message to send.
     *
     * @return mixed
     */
    protected function getMessage(mixed $notifiable, Notification $notification)
    {
        $message = $notification->toIntelliSms($notifiable);

        if (is_string($message)) {
            $message = new IntelliSmsMessage($message);
        }

        return $message;
    }

    /**
     * Get the address to send a notification to.
     *
     * @param  mixed  $notifiable
     * @param  Notification|null  $notification
     *
     * @return mixed
     * @throws CouldNotSendNotification
     */
    protected function getTo(mixed $notifiable, ?Notification $notification = null)
    {
        if (method_exists($notifiable, $method = 'routeNotificationForIntelliSms')) {
            return $notifiable->{$method}($notification);
        }

        if ($notifiable->routeNotificationFor(self::class, $notification)) {
            return $notifiable->routeNotificationFor(self::class, $notification);
        }

        if ($notifiable->routeNotificationFor('IntelliSms', $notification)) {
            return $notifiable->routeNotificationFor('IntelliSms', $notification);
        }

        $expectedKeys = ['mobile', 'mobile_number', 'phone', 'phone_number'];

        foreach ($expectedKeys as $key) {
            if (isset($notifiable->{$key})) {
                return $notifiable->{$key};
            }
        }

        throw new IntelliSmsException('Recipient number is missing');
    }
}
