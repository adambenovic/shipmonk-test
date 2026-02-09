<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;

/**
 * A sorted linked list that holds string values in ascending order.
 *
 * Sorting uses byte-level comparison via {@see strcmp()}, which follows UTF-8
 * byte order rather than locale-aware collation. Uppercase letters sort before
 * lowercase, and multi-byte characters sort after all ASCII characters.
 *
 * @extends AbstractSortedLinkedList<string>
 */
final class StringSortedLinkedList extends AbstractSortedLinkedList
{
    #[\Override]
    public function getValueType(): ValueType
    {
        return ValueType::String;
    }

    /**
     * Returns the first (smallest) string in the list.
     *
     * @return string
     */
    #[\Override]
    public function first(): string
    {
        /** @var string */
        return parent::first();
    }

    /**
     * Returns the last (largest) string in the list.
     *
     * @return string
     */
    #[\Override]
    public function last(): string
    {
        /** @var string */
        return parent::last();
    }

    #[\Override]
    protected function validateValue(int|string $value): void
    {
        if (!is_string($value)) {
            throw TypeMismatchException::create(ValueType::String, $value);
        }
    }

    #[\Override]
    protected function compareValues(int|string $a, int|string $b): int
    {
        if (!is_string($a) || !is_string($b)) {
            throw new \LogicException('StringSortedLinkedList can only compare string values.');
        }

        return strcmp($a, $b);
    }
}
