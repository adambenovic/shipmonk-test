<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;

/**
 * A sorted linked list that holds integer values in ascending order.
 *
 * @extends AbstractSortedLinkedList<int>
 */
final class IntSortedLinkedList extends AbstractSortedLinkedList
{
    #[\Override]
    public function getValueType(): ValueType
    {
        return ValueType::Integer;
    }

    /**
     * Returns the first (smallest) integer in the list.
     *
     * @return int
     */
    #[\Override]
    public function first(): int
    {
        /** @var int */
        return parent::first();
    }

    /**
     * Returns the last (largest) integer in the list.
     *
     * @return int
     */
    #[\Override]
    public function last(): int
    {
        /** @var int */
        return parent::last();
    }

    #[\Override]
    protected function validateValue(int|string $value): void
    {
        if (!is_int($value)) {
            throw TypeMismatchException::create(ValueType::Integer, $value);
        }
    }

    #[\Override]
    protected function compareValues(int|string $a, int|string $b): int
    {
        if (!is_int($a) || !is_int($b)) {
            throw new \LogicException('IntSortedLinkedList can only compare integer values.');
        }

        return $a <=> $b;
    }
}
