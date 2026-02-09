<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

use AdamBenovic\SortedLinkedList\Exception\EmptyListException;

/**
 * Base implementation of a sorted linked list.
 *
 * Uses the Template Method pattern: subclasses define {@see validateValue()}
 * and {@see compareValues()} to specialize for a concrete value type.
 *
 * @template T of int|string
 *
 * @implements SortedLinkedListInterface<T>
 *
 * @phpstan-consistent-constructor
 */
abstract class AbstractSortedLinkedList implements SortedLinkedListInterface
{
    protected ?Node $head = null;

    protected ?Node $tail = null;

    /**
     * Number of elements in the list.
     *
     * @var int<0, max>
     */
    public private(set) int $size = 0;

    /**
     * Validates that the given value matches this list's accepted type.
     *
     * @param T $value
     *
     * @throws \AdamBenovic\SortedLinkedList\Exception\TypeMismatchException
     */
    abstract protected function validateValue(int|string $value): void;

    /**
     * Compares two values of type T.
     *
     * @param T $a
     * @param T $b
     *
     * @return int Negative if $a < $b, zero if equal, positive if $a > $b.
     */
    abstract protected function compareValues(int|string $a, int|string $b): int;

    /**
     * Returns the value type this list accepts, or null if not yet determined.
     */
    abstract public function getValueType(): ?ValueType;

    /**
     * Creates a new empty instance of this list, preserving any configuration.
     *
     * Subclasses may override this to carry over state such as the detected
     * value type in {@see SortedLinkedList}.
     *
     * @return static
     */
    protected function createEmpty(): static
    {
        /** @var static */
        return new static();
    }

    #[\Override]
    public function insert(int|string $value): void
    {
        $this->validateValue($value);

        $newNode = new Node($value);

        if ($this->head === null || $this->compareValues($value, $this->headValue()) <= 0) {
            $newNode->next = $this->head;
            $this->head = $newNode;

            if ($this->tail === null) {
                $this->tail = $newNode;
            }
        } else {
            $current = $this->head;

            while ($current->next !== null && $this->compareValues($value, $this->nodeValue($current->next)) > 0) {
                $current = $current->next;
            }

            $newNode->next = $current->next;
            $current->next = $newNode;

            if ($newNode->next === null) {
                $this->tail = $newNode;
            }
        }

        $this->size++;
    }

    #[\Override]
    public function remove(int|string $value): bool
    {
        if ($this->head === null || !$this->isValueCompatible($value)) {
            return false;
        }

        // Head removal
        if ($this->compareValues($this->headValue(), $value) === 0) {
            $this->head = $this->head->next;

            if ($this->head === null) {
                $this->tail = null;
            }

            $this->decrementSize();

            return true;
        }

        $current = $this->head;

        while ($current->next !== null) {
            $nextValue = $this->nodeValue($current->next);

            if ($this->compareValues($nextValue, $value) === 0) {
                $current->next = $current->next->next;

                if ($current->next === null) {
                    $this->tail = $current;
                }

                $this->decrementSize();

                return true;
            }

            // Since the list is sorted, stop early if we've passed where the value would be.
            if ($this->compareValues($nextValue, $value) > 0) {
                return false;
            }

            $current = $current->next;
        }

        return false;
    }

    #[\Override]
    public function contains(int|string $value): bool
    {
        if (!$this->isValueCompatible($value)) {
            return false;
        }

        $current = $this->head;

        while ($current !== null) {
            $cmp = $this->compareValues($this->nodeValue($current), $value);

            if ($cmp === 0) {
                return true;
            }

            // Stop early: all remaining values are greater.
            if ($cmp > 0) {
                return false;
            }

            $current = $current->next;
        }

        return false;
    }

    #[\Override]
    public function first(): int|string
    {
        if ($this->head === null) {
            throw EmptyListException::create('first');
        }

        /** @var T */
        return $this->head->value;
    }

    #[\Override]
    public function last(): int|string
    {
        if ($this->tail === null) {
            throw EmptyListException::create('last');
        }

        /** @var T */
        return $this->tail->value;
    }

    /**
     * @return list<T>
     */
    #[\Override]
    public function toArray(): array
    {
        /** @var list<T> $result */
        $result = [];
        $current = $this->head;

        while ($current !== null) {
            /** @var T $value */
            $value = $current->value;
            $result[] = $value;
            $current = $current->next;
        }

        return $result;
    }

    #[\Override]
    public function isEmpty(): bool
    {
        return $this->head === null;
    }

    #[\Override]
    public function clear(): void
    {
        $this->head = null;
        $this->tail = null;
        $this->size = 0;
    }

    /**
     * @return int<0, max>
     */
    #[\Override]
    public function count(): int
    {
        return $this->size;
    }

    /**
     * @return \Generator<int, T>
     */
    #[\Override]
    public function getIterator(): \Generator
    {
        $current = $this->head;
        $index = 0;

        while ($current !== null) {
            /** @var T $value */
            $value = $current->value;
            yield $index => $value;
            $current = $current->next;
            $index++;
        }
    }

    /**
     * @return list<T>
     */
    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    #[\Override]
    public function __toString(): string
    {
        $valueType = $this->getValueType();
        $type = $valueType !== null ? $valueType->value : 'unknown';
        $values = implode(', ', array_map(
            static fn (int|string $v): string => is_string($v) ? sprintf('"%s"', addcslashes($v, '"\\')) : (string) $v,
            $this->toArray(),
        ));

        return sprintf('SortedLinkedList<%s>[%s]', $type, $values);
    }

    #[\Override]
    public function filter(callable $callback): static
    {
        $filtered = $this->createEmpty();

        $current = $this->head;

        /** @var Node|null $tail */
        $tail = null;

        while ($current !== null) {
            /** @var T $value */
            $value = $current->value;

            if ($callback($value)) {
                $tail = $this->appendNode($filtered, $tail, $value);
            }

            $current = $current->next;
        }

        /** @var static */
        return $filtered;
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

        $merged = $this->createEmpty();

        $a = $this->head;
        $b = $other->head;

        /** @var Node|null $tail */
        $tail = null;

        // Merge two sorted lists in O(n + m) using the merge step of merge sort.
        while ($a !== null && $b !== null) {
            /** @var T $aVal */
            $aVal = $a->value;
            /** @var T $bVal */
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
            /** @var T $aVal */
            $aVal = $a->value;
            $tail = $this->appendNode($merged, $tail, $aVal);
            $a = $a->next;
        }

        while ($b !== null) {
            /** @var T $bVal */
            $bVal = $b->value;
            $tail = $this->appendNode($merged, $tail, $bVal);
            $b = $b->next;
        }

        /** @var static */
        return $merged;
    }

    /**
     * Extracts the value from the head node with proper type.
     *
     * @return T
     */
    private function headValue(): int|string
    {
        if ($this->head === null) {
            throw new \LogicException('Cannot access head value of an empty list.');
        }

        /** @var T */
        return $this->head->value;
    }

    /**
     * Extracts the value from a node with proper type.
     *
     * @return T
     */
    private function nodeValue(Node $node): int|string
    {
        /** @var T */
        return $node->value;
    }

    /**
     * Checks whether the given value is type-compatible with this list.
     *
     * Returns true if the list has no type constraint (e.g., untyped SortedLinkedList),
     * or if the value matches the list's declared/detected type.
     */
    private function isValueCompatible(int|string $value): bool
    {
        $listType = $this->getValueType();

        if ($listType === null) {
            return true;
        }

        return ValueType::fromValue($value) === $listType;
    }

    /**
     * Appends a new node to the end of the list being built, updating the tail pointer.
     *
     * @param self<T> $list
     * @param T $value
     */
    protected function appendNode(self $list, ?Node $tail, int|string $value): Node
    {
        $newNode = new Node($value);

        if ($list->head === null) {
            $list->head = $newNode;
        } else {
            if ($tail === null) {
                throw new \LogicException('Tail must not be null when list is non-empty.');
            }

            $tail->next = $newNode;
        }

        $list->tail = $newNode;
        $list->size++;

        return $newNode;
    }

    /**
     * Safely decrements the size counter.
     */
    private function decrementSize(): void
    {
        if ($this->size <= 0) {
            throw new \LogicException('Cannot decrement size below zero.');
        }

        /** @var int<0, max> $newSize */
        $newSize = $this->size - 1;
        $this->size = $newSize;
    }
}
