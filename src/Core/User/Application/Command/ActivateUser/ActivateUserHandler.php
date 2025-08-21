<?php

namespace App\Core\User\Application\Command\ActivateUser;

use App\Core\User\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ActivateUserHandler
{
    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
    }

    public function __invoke(ActivateUserCommand $command): void
    {
        $user = $this->userRepository->getByEmail($command->email);

        if (!$user) {
            throw new \InvalidArgumentException(sprintf('User with email "%s" not found.', $command->email));
        }

        $user->setActive($command->isActive);
        $this->userRepository->save($user);
        $this->userRepository->flush();
    }
}
