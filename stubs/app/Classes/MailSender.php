<?php

namespace App\Classes;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class MailSender
{
    protected string|array|null $to = null;

    protected string|array|null $replyTo = null;

    protected string|array|null $cc = null;

    protected string|array|null $cco = null;

    protected ?string $template = null;

    protected ?string $subject = null;

    protected array $variables = [];

    public function to(string|array $to): static
    {
        $this->to = $to;

        return $this;
    }

    public function replyTo(string|array $replyTo): static
    {
        $this->replyTo = $replyTo;

        return $this;
    }

    public function cc(string|array $cc): static
    {
        $this->cc = $cc;

        return $this;
    }

    public function cco(string|array $cco): static
    {
        $this->cco = $cco;

        return $this;
    }

    public function bcc(string|array $bcc): static
    {
        return $this->cco($bcc);
    }

    public function template(string $template, array $variables = []): static
    {
        $this->template = $template;
        $this->variables($variables);

        return $this;
    }

    public function subject(string $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    public function variables(array $variables): static
    {
        $this->variables = [
            ...$this->variables,
            ...$variables,
        ];

        return $this;
    }

    public function with(string|array $key, mixed $value = null): static
    {
        if(is_array($key)){
            return $this->variables($key);
        }

        $this->variables[$key] = $value;

        return $this;
    }

    public function send(): bool
    {
        $this->validate();

        Mail::send($this->template, $this->variables, function(Message $message): void {
            $message->to($this->to);

            if($this->subject){
                $message->subject($this->subject);
            }

            if($this->replyTo){
                $message->replyTo($this->replyTo);
            }

            if($this->cc){
                $message->cc($this->cc);
            }

            if($this->cco){
                $message->bcc($this->cco);
            }
        });

        return true;
    }

    protected function validate(): void
    {
        if(!$this->to){
            throw new InvalidArgumentException('Mail recipient is required.');
        }

        if(!$this->template){
            throw new InvalidArgumentException('Mail template is required.');
        }
    }
}
