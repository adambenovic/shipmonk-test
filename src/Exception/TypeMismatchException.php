<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Exception;

use AdamBenovic\SortedLinkedList\ValueType;

/**
 * Thrown when a value of the wrong type is inserted into a typed sorted linked list.
 */
final class TypeMismatchException extends \InvalidArgumentException
{
    public static function create(ValueType $expected, int|string $actual): self
    {
        return new self(sprintf(
            'Expected value of type "%s", got "%s" (%s).',
            $expected->value,
            get_debug_type($actual),
            var_export($actual, true),
        ));
    }
}
