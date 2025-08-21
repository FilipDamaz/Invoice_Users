<?php

namespace App\Common\Bus;

use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

class QueryBus implements QueryBusInterface
{
    private MessageBusInterface $queryBus;

    public function __construct(MessageBusInterface $queryBus)
    {
        $this->queryBus = $queryBus;
    }

    /**
     * @param list<\Symfony\Component\Messenger\Stamp\StampInterface> $stamps
     */
    public function dispatch(mixed $message, array $stamps = []): mixed
    {
        $envelope = $this->queryBus->dispatch($message, $stamps);

        $handledStamp = $envelope->last(HandledStamp::class);

        return $handledStamp?->getResult();
    }
}
