<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;

/**
 * A sorted linked list that automatically detects whether it holds
 * integers or strings from the first inserted value.
 *
 * This is the primary entry point for the library. The value type is
 * locked on first insertion and enforced for all subsequent operations.
 *
 * Usage:
 *
 *     $list = new SortedLinkedList();
 *     $list->insert(42);   // type is now "integer"
 *     $list->insert(7);    // OK
 *     $list->insert('no'); // throws TypeMismatchException
 *
 * You can also pre-declare the type or use the factory:
 *
 *     $ints    = new SortedLinkedList(ValueType::Integer);
 *     $strings = SortedLinkedList::of('cherry', 'apple', 'banana');
 *
 * @extends AbstractSortedLinkedList<int|string>
 */
final class SortedLinkedList extends AbstractSortedLinkedList
{
    private ?ValueType $valueType;

    /**
     * @param ValueType|null $valueType Pre-declare the accepted type, or null to auto-detect on first insert.
     */
    public function __construct(?ValueType $valueType = null)
    {
        $this->valueType = $valueType;
    }

    /**
     * Creates a sorted linked list pre-populated with the given values.
     *
     * The type is inferred from the first value. All values must be of the same type.
     *
     * @throws TypeMismatchException If values contain mixed types.
     */
    public static function of(int|string ...$values): self
    {
        $list = new self();

        foreach ($values as $value) {
            $list->insert($value);
        }

        return $list;
    }

    #[\Override]
    public function getValueType(): ?ValueType
    {
        return $this->valueType;
    }

    #[\Override]
    protected function createEmpty(): static
    {
        /** @var static */
        return new self($this->valueType);
    }

    #[\Override]
    protected function validateValue(int|string $value): void
    {
        $type = ValueType::fromValue($value);

        if ($this->valueType === null) {
            $this->valueType = $type;

            return;
        }

        if ($this->valueType !== $type) {
            throw TypeMismatchException::create($this->valueType, $value);
        }
    }

    #[\Override]
    protected function compareValues(int|string $a, int|string $b): int
    {
        return match ($this->valueType) {
            ValueType::Integer => is_int($a) && is_int($b)
                ? $a <=> $b
                : throw new \LogicException('SortedLinkedList<integer> can only compare integer values.'),
            ValueType::String => is_string($a) && is_string($b)
                ? strcmp($a, $b)
                : throw new \LogicException('SortedLinkedList<string> can only compare string values.'),
            null => throw new \LogicException('Cannot compare values: list type has not been determined yet.'),
        };
    }

    #[\Override]
    public function merge(SortedLinkedListInterface $other): static
    {
        if (!$other instanceof static) {
            throw new \InvalidArgumentException(sprintf(
                'Cannot merge %s with %s.',
                static::class,
                $other::class,
            ));
        }

        // Validate type compatibility before merging.
        if ($this->valueType !== null && $other->valueType !== null && $this->valueType !== $other->valueType) {
            throw new \InvalidArgumentException(sprintf(
                'Cannot merge SortedLinkedList<%s> with SortedLinkedList<%s>.',
                $this->valueType->value,
                $other->valueType->value,
            ));
        }

        // Determine the resolved type: prefer a known type over null.
        $resolvedType = $this->valueType ?? $other->valueType;

        /** @var static $merged */
        $merged = new self($resolvedType);

        $a = $this->head;
        $b = $other->head;

        /** @var Node|null $tail */
        $tail = null;

        while ($a !== null && $b !== null) {
            /** @var int|string $aVal */
            $aVal = $a->value;
            /** @var int|string $bVal */
            $bVal = $b->value;

            if ($this->compareValues($aVal, $bVal) <= 0) {
                $tail = $this->appendNode($merged, $tail, $aVal);
                $a = $a->next;
            } else {
                $tail = $this->appendNode($merged, $tail, $bVal);
                $b = $b->next;
            }
        }

        while ($a !== null) {
            $tail = $this->appendNode($merged, $tail, $a->value);
            $a = $a->next;
        }

        while ($b !== null) {
            $tail = $this->appendNode($merged, $tail, $b->value);
            $b = $b->next;
        }

        /** @var static */
        return $merged;
    }
}
