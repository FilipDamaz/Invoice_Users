<?php

namespace App\Core\Invoice\Application\Command\CreateInvoice;

use App\Core\Invoice\Domain\Exception\InvoiceException;
use App\Core\Invoice\Domain\Invoice;
use App\Core\User\Domain\Repository\UserRepositoryInterface;
use App\Core\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateInvoiceHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly InvoiceRepositoryInterface $invoiceRepository
    ) {
    }

    public function __invoke(CreateInvoiceCommand $command): void
    {
        if ($command->amount <= 0) {
            throw new InvoiceException('Invoice amount must be greater than zero.');
        }

        $user = $this->userRepository->getByEmail($command->email);

        if (!$user) {
            throw new \InvalidArgumentException(sprintf('User with email "%s" not found.', $command->email));
        }

        if (!$user->isActive()) {
            throw new InvoiceException(sprintf('Cannot create invoice for inactive user "%s".', $command->email));
        }

        $invoice = new Invoice($user, $command->amount);
        $this->invoiceRepository->save($invoice);
        $this->invoiceRepository->flush();
    }
}
