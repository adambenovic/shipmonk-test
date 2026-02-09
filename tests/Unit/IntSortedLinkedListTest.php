<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Tests\Unit;

use AdamBenovic\SortedLinkedList\AbstractSortedLinkedList;
use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;
use AdamBenovic\SortedLinkedList\IntSortedLinkedList;
use AdamBenovic\SortedLinkedList\StringSortedLinkedList;
use AdamBenovic\SortedLinkedList\ValueType;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(IntSortedLinkedList::class)]
#[CoversClass(AbstractSortedLinkedList::class)]
final class IntSortedLinkedListTest extends TestCase
{
    /** @use SortedLinkedListTestTrait<int> */
    use SortedLinkedListTestTrait;

    /**
     * @return IntSortedLinkedList
     */
    protected function createList(): AbstractSortedLinkedList
    {
        return new IntSortedLinkedList();
    }

    /**
     * @return list<int>
     */
    protected function getSampleValues(): array
    {
        return [-100, -5, 0, 1, 3, 42, 999];
    }

    protected function getInvalidTypeValue(): string
    {
        return 'not-an-int';
    }

    #[Test]
    public function valueTypeIsInteger(): void
    {
        $list = new IntSortedLinkedList();

        self::assertSame(ValueType::Integer, $list->getValueType());
    }

    #[Test]
    public function rejectsStringValue(): void
    {
        $list = new IntSortedLinkedList();

        $this->expectException(TypeMismatchException::class);
        $this->expectExceptionMessage('Expected value of type "integer"');

        /** @phpstan-ignore argument.type */
        $list->insert('hello');
    }

    #[Test]
    public function sortsNegativeNumbers(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(-3);
        $list->insert(-1);
        $list->insert(-5);
        $list->insert(-2);

        self::assertSame([-5, -3, -2, -1], $list->toArray());
    }

    #[Test]
    public function handlesZero(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(0);
        $list->insert(-1);
        $list->insert(1);

        self::assertSame([-1, 0, 1], $list->toArray());
        self::assertTrue($list->contains(0));
    }

    #[Test]
    public function handlesLargeIntegers(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(PHP_INT_MAX);
        $list->insert(PHP_INT_MIN);
        $list->insert(0);

        self::assertSame([PHP_INT_MIN, 0, PHP_INT_MAX], $list->toArray());
    }

    #[Test]
    public function firstReturnsInt(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(42);

        $first = $list->first();

        self::assertSame(42, $first);
    }

    #[Test]
    public function lastReturnsInt(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(42);

        $last = $list->last();

        self::assertSame(42, $last);
    }

    #[Test]
    public function filterPreservesType(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(1);
        $list->insert(2);
        $list->insert(3);
        $list->insert(4);
        $list->insert(5);

        $even = $list->filter(static fn (int|string $v): bool => $v % 2 === 0);

        self::assertInstanceOf(IntSortedLinkedList::class, $even);
        self::assertSame([2, 4], $even->toArray());
    }

    #[Test]
    public function mergePreservesType(): void
    {
        $a = new IntSortedLinkedList();
        $a->insert(1);
        $a->insert(3);

        $b = new IntSortedLinkedList();
        $b->insert(2);
        $b->insert(4);

        $merged = $a->merge($b);

        self::assertInstanceOf(IntSortedLinkedList::class, $merged);
        self::assertSame([1, 2, 3, 4], $merged->toArray());
    }

    #[Test]
    public function toStringShowsIntegers(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(3);
        $list->insert(1);
        $list->insert(2);

        self::assertSame('SortedLinkedList<integer>[1, 2, 3]', (string) $list);
    }

    #[Test]
    public function typeMismatchExceptionMessageContainsActualValue(): void
    {
        $list = new IntSortedLinkedList();

        try {
            /** @phpstan-ignore argument.type */
            $list->insert('oops');
            self::fail('Expected TypeMismatchException');
        } catch (TypeMismatchException $e) {
            self::assertStringContainsString('integer', $e->getMessage());
            self::assertStringContainsString('string', $e->getMessage());
            self::assertStringContainsString('oops', $e->getMessage());
        }
    }

    #[Test]
    public function mergeRejectsIncompatibleListType(): void
    {
        $intList = new IntSortedLinkedList();
        $intList->insert(1);

        $stringList = new StringSortedLinkedList();
        $stringList->insert('a');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot merge');

        /** @phpstan-ignore argument.type */
        $intList->merge($stringList);
    }

    #[Test]
    public function containsReturnsFalseForWrongType(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(1);
        $list->insert(2);

        /** @phpstan-ignore argument.type */
        self::assertFalse($list->contains('hello'));
    }

    #[Test]
    public function removeReturnsFalseForWrongType(): void
    {
        $list = new IntSortedLinkedList();
        $list->insert(1);
        $list->insert(2);

        /** @phpstan-ignore argument.type */
        self::assertFalse($list->remove('hello'));
    }
}
