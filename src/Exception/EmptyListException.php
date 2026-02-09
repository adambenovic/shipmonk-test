<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Exception;

/**
 * Thrown when accessing elements of an empty sorted linked list.
 */
final class EmptyListException extends \UnderflowException
{
    public static function create(string $method): self
    {
        return new self(sprintf(
            'Cannot call %s() on an empty sorted linked list.',
            $method,
        ));
    }
}
