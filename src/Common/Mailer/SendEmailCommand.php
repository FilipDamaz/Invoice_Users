<?php

namespace App\Common\Mailer;

class SendEmailCommand
{
    public function __construct(
        public readonly string $recipient,
        public readonly string $subject,
        public readonly string $message
    ) {
    }
}
