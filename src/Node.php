<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList;

/**
 * Internal node of a sorted linked list.
 *
 * Each node holds an immutable value and a mutable pointer to the next node.
 *
 * @internal This class is not part of the public API.
 */
final class Node
{
    public function __construct(
        public readonly int|string $value,
        public ?self $next = null,
    ) {
    }
}
