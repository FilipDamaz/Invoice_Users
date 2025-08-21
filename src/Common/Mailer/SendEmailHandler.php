<?php

namespace App\Common\Mailer;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SendEmailHandler
{
    public function __construct(private readonly MailerInterface $mailer)
    {
    }

    public function __invoke(SendEmailCommand $command): void
    {
        $this->mailer->send($command->recipient, $command->subject, $command->message);
    }
}
