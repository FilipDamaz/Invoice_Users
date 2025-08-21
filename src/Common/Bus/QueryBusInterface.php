<?php

namespace App\Common\Bus;

interface QueryBusInterface
{
    /**
     * Dispatches the given message.
     *
     * @param object $message
     * @param array  $stamps
     *
     * @return mixed
     */

    /**
     * @param list<\Symfony\Component\Messenger\Stamp\StampInterface> $stamps
     */
    public function dispatch(mixed $message, array $stamps = []): mixed;
}
