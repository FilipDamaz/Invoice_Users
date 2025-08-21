<?php

namespace App\Core\User\UserInterface\Cli;

use App\Core\User\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:user:get-inactive-emails',
    description: 'Fetches emails of inactive users.'
)]
class GetInactiveUserEmailsCommand extends Command
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $inactiveEmails = $this->userRepository->findInactiveUserEmails();

        if (empty($inactiveEmails)) {
            $output->writeln('No inactive users found.');
            return Command::SUCCESS;
        }

        $output->writeln('Inactive user emails:');
        foreach ($inactiveEmails as $email) {
            $output->writeln($email);
        }

        return Command::SUCCESS;
    }
}
