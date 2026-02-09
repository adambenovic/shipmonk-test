<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Tests\Unit;

use AdamBenovic\SortedLinkedList\Node;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Node::class)]
final class NodeTest extends TestCase
{
    #[Test]
    public function constructsWithIntValue(): void
    {
        $node = new Node(42);

        self::assertSame(42, $node->value);
        self::assertNull($node->next);
    }

    #[Test]
    public function constructsWithStringValue(): void
    {
        $node = new Node('hello');

        self::assertSame('hello', $node->value);
        self::assertNull($node->next);
    }

    #[Test]
    public function linksToNextNode(): void
    {
        $second = new Node(10);
        $first = new Node(10, $second);

        self::assertSame($second, $first->next);
        self::assertSame(10, $first->next->value);
    }

    #[Test]
    public function nextIsMutable(): void
    {
        $node = new Node(1);
        self::assertNull($node->next);

        $other = new Node(1);
        $node->next = $other;

        self::assertSame($other, $node->next);
    }

    #[Test]
    public function valueIsReadonly(): void
    {
        $node = new Node(99);

        // Verify readonly by reflection
        $reflection = new \ReflectionProperty(Node::class, 'value');
        self::assertTrue($reflection->isReadOnly());
    }
}
