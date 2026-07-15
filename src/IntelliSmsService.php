<?php

declare(strict_types=1);

namespace ZanySoft\LaravelIntelliSms;

use IntelliSMS;
use ZanySoft\LaravelIntelliSms\Exceptions\IntelliSmsException;
use ZanySoft\LaravelIntelliSms\Messages\IntelliSmsMessage;

class IntelliSmsService
{
    protected IntelliSmsMessage $message;

    protected IntelliSMS $client;

    protected string|array|null $to = null;

    protected string $content = '';

    protected ?string $from = null;

    public function __construct(string|IntelliSmsMessage $message = '')
    {
        require_once __DIR__.'/../sdk/IntelliSMS.php';

        $this->client = new IntelliSMS();

        $this->client->AccessKey = config('intellisms.access_key');
        $this->client->SecretKey = config('intellisms.secret_key');

        $this->client->MaxConCatMsgs = config('intellisms.max_concat', 1);

        $this->message = $message instanceof IntelliSmsMessage ? $message : new IntelliSmsMessage($message);
    }

    /**
     * @param  string|IntelliSmsMessage  $message
     * @return $this
     */
    public function make(string|IntelliSmsMessage $message = ''): self
    {
        return new static($message);
    }

    /**
     * @param  string  $from
     * @return $this
     */
    public function from(string $from): self
    {
        $this->message->from($from);

        return $this;
    }

    /**
     * @param  string|array  $to
     * @return $this
     */
    public function to(string|array $to): self
    {
        $this->message->to($to);

        return $this;
    }

    /**
     * @param  string  $message
     * @return $this
     */
    public function content(string $message): self
    {
        $this->message->from($message);

        return $this;
    }

    /**
     * @return array
     * @throws IntelliSmsException
     */
    public function send(): array
    {

        if (! $this->message->to) {
            throw new IntelliSmsException('Recipient number is missing');
        }

        if (! $this->message->content) {
            throw new IntelliSmsException('The content is missing');
        }

        $to = is_array($this->message->to) ? implode(',', $this->message->to) : $this->message->to;
        $from = $this->message->from ?? config('intellisms.from');
        $content = $this->message->content;

        $statuses = $this->client->SendMessage($to, $content, $from);

        foreach ($statuses as $status) {
            if ($status['Result'] !== 'OK') {
                throw new IntelliSmsException($status['Result'], response: $status);
            }
        }

        return $statuses;
    }

    /**
     * @return int
     */
    public function balance(): int
    {
        $balance = $this->client->GetBalance();

        return (int) $balance['Balance'];
    }
}
