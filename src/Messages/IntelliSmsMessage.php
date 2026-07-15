<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms\Messages;

class IntelliSmsMessage
{
    /**
     * SMS body.
     */
    public string $content = '';

    /**
     * Sender ID.
     */
    public ?string $from = null;

    /**
     * Send as Unicode.
     */
    public bool $unicode = false;

    /**
     * Recipient(s). Optional because the notifiable
     * usually provides the phone number.
     */
    public string|array|null $to = null;

    public function __construct(string $content = '')
    {
        $this->content = $content;
    }

    public function content(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function from(string $from): static
    {
        $this->from = $from;

        return $this;
    }

    public function to(string|array $to): static
    {
        $this->to = $to;

        return $this;
    }

    public function unicode(bool $unicode = true): static
    {
        $this->unicode = $unicode;

        return $this;
    }

    public static function make(string $content = ''): static
    {
        return new static($content);
    }
}
