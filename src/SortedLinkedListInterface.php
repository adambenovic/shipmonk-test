<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

/**
 * Contract for a sorted linked list that holds values of a single type.
 *
 * Implementations must maintain values in ascending sorted order at all times.
 * The list accepts either int or string values, but never both in the same instance.
 *
 * @template T of int|string
 *
 * @extends \IteratorAggregate<int, T>
 */
interface SortedLinkedListInterface extends \Countable, \IteratorAggregate, \JsonSerializable, \Stringable
{
    /**
     * Inserts a value into the list, maintaining sorted order.
     *
     * Duplicate values are allowed and placed adjacent to equal values.
     *
     * @param T $value
     *
     * @throws \AdamBenovic\SortedLinkedList\Exception\TypeMismatchException If the value type does not match the list type.
     */
    public function insert(int|string $value): void;

    /**
     * Removes the first occurrence of the given value.
     *
     * @param T $value
     *
     * @return bool True if the value was found and removed, false otherwise.
     */
    public function remove(int|string $value): bool;

    /**
     * Checks whether the list contains the given value.
     *
     * @param T $value
     */
    public function contains(int|string $value): bool;

    /**
     * Returns the first (smallest) value in the list.
     *
     * @return T
     *
     * @throws \AdamBenovic\SortedLinkedList\Exception\EmptyListException If the list is empty.
     */
    public function first(): int|string;

    /**
     * Returns the last (largest) value in the list.
     *
     * @return T
     *
     * @throws \AdamBenovic\SortedLinkedList\Exception\EmptyListException If the list is empty.
     */
    public function last(): int|string;

    /**
     * Returns all values as a sorted array.
     *
     * @return list<T>
     */
    public function toArray(): array;

    /**
     * Checks whether the list is empty.
     */
    public function isEmpty(): bool;

    /**
     * Removes all values from the list.
     */
    public function clear(): void;

    /**
     * Returns a new list containing only values that satisfy the callback.
     *
     * @param callable(T): bool $callback
     *
     * @return static
     */
    public function filter(callable $callback): static;

    /**
     * Merges another sorted linked list of the same type into a new list.
     *
     * @param self<T> $other
     *
     * @return static A new sorted linked list containing values from both lists.
     *
     * @throws \InvalidArgumentException If $other is not an instance of the same concrete class.
     */
    public function merge(self $other): static;
}
