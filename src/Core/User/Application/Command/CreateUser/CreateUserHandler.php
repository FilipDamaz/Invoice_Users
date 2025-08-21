<?php

namespace App\Core\User\Application\Command\CreateUser;

use App\Common\Mailer\MailerInterface;
use App\Common\Mailer\SendEmailCommand;
use App\Core\User\Application\Command\CreateUser\CreateUserCommand;
use App\Core\User\Domain\Repository\UserRepositoryInterface;
use App\Core\User\Domain\User;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsMessageHandler]
class CreateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly MessageBusInterface $bus
    ) {
    }

    public function __invoke(CreateUserCommand $command): void
    {
        $user = new User($command->email);
        $this->userRepository->save($user);
        $this->userRepository->flush();

        $this->bus->dispatch(new SendEmailCommand(
            $user->getEmail(),
            'Account Registration',
            'Zarejestrowano konto w systemie. Aktywacja konta trwa do 24h'
        ));
    }
}
