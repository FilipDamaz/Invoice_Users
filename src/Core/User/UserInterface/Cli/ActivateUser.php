<?php

namespace App\Core\User\UserInterface\Cli;

use App\Core\User\Application\Command\ActivateUser\ActivateUserCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(
    name: 'app:user:active',
    description: 'Activate or deactivate a user'
)]
class ActivateUser extends Command
{
    public function __construct(private readonly MessageBusInterface $bus)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = $input->getArgument('email');
        $isActive = filter_var($input->getArgument('active'), FILTER_VALIDATE_BOOLEAN);

        $this->bus->dispatch(new ActivateUserCommand($email, $isActive));

        $output->writeln(sprintf(
            'User with email "%s" has been %s.',
            $email,
            $isActive ? 'activated' : 'deactivated'
        ));

        return Command::SUCCESS;
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'The email of the user');
        $this->addArgument('active', InputArgument::REQUIRED, 'Set to true to activate or false to deactivate the user');
    }
}
