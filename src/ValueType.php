<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

/**
 * Enumerates the allowed value types for a sorted linked list.
 */
enum ValueType: string
{
    case Integer = 'integer';
    case String = 'string';

    /**
     * Resolves the ValueType from a given value.
     */
    public static function fromValue(int|string $value): self
    {
        return match (true) {
            is_int($value) => self::Integer,
            is_string($value) => self::String,
        };
    }
}
