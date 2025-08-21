<?php

namespace App\Core\Invoice\Application\Query\GetInvoicesByStatusAndAmountGreater;

use App\Core\Invoice\Application\DTO\InvoiceDTO;
use App\Core\Invoice\Domain\Invoice;
use App\Core\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Core\Invoice\Domain\Status\InvoiceStatus;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class GetInvoicesByStatusAndAmountGreaterHandler
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $invoiceRepository
    ) {
    }

    /**
     * @return InvoiceDTO[]
     */
    public function __invoke(GetInvoicesByStatusAndAmountGreaterQuery $query): array
    {
        $status = InvoiceStatus::tryFrom($query->status);
        if ($status === null) {
            throw new \InvalidArgumentException(sprintf('Invalid status: %s', $query->status));
        }

        $invoices = $this->invoiceRepository->getInvoicesWithGreaterAmountAndStatus(
            $query->amount,
            $status
        );

        return array_map(function (Invoice $invoice) {
            $id = $invoice->getId();
            if ($id === null) {
                throw new \LogicException('Invoice from repository has no ID.');
            }

            return new InvoiceDTO(
                $id,
                $invoice->getUser()->getEmail(),
                $invoice->getAmount()
            );
        }, $invoices);
    }
}
