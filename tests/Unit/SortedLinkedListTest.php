<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Tests\Unit;

use AdamBenovic\SortedLinkedList\AbstractSortedLinkedList;
use AdamBenovic\SortedLinkedList\Exception\EmptyListException;
use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;
use AdamBenovic\SortedLinkedList\SortedLinkedList;
use AdamBenovic\SortedLinkedList\ValueType;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(SortedLinkedList::class)]
#[CoversClass(AbstractSortedLinkedList::class)]
final class SortedLinkedListTest extends TestCase
{
    /** @use SortedLinkedListTestTrait<int|string> */
    use SortedLinkedListTestTrait;

    protected function createList(): AbstractSortedLinkedList
    {
        return new SortedLinkedList(ValueType::Integer);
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

    // ---------------------------------------------------------------
    // Auto-detection
    // ---------------------------------------------------------------

    #[Test]
    public function newListHasNoValueType(): void
    {
        $list = new SortedLinkedList();

        self::assertNull($list->getValueType());
        self::assertTrue($list->isEmpty());
    }

    #[Test]
    public function detectsIntegerTypeOnFirstInsert(): void
    {
        $list = new SortedLinkedList();
        $list->insert(42);

        self::assertSame(ValueType::Integer, $list->getValueType());
    }

    #[Test]
    public function detectsStringTypeOnFirstInsert(): void
    {
        $list = new SortedLinkedList();
        $list->insert('hello');

        self::assertSame(ValueType::String, $list->getValueType());
    }

    #[Test]
    public function rejectsStringAfterIntDetected(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);

        $this->expectException(TypeMismatchException::class);
        $list->insert('nope');
    }

    #[Test]
    public function rejectsIntAfterStringDetected(): void
    {
        $list = new SortedLinkedList();
        $list->insert('hello');

        $this->expectException(TypeMismatchException::class);
        $list->insert(42);
    }

    // ---------------------------------------------------------------
    // Explicit type via constructor
    // ---------------------------------------------------------------

    #[Test]
    public function constructorPreDeclaresIntegerType(): void
    {
        $list = new SortedLinkedList(ValueType::Integer);

        self::assertSame(ValueType::Integer, $list->getValueType());
        self::assertTrue($list->isEmpty());

        $list->insert(5);
        self::assertSame([5], $list->toArray());
    }

    #[Test]
    public function constructorPreDeclaresStringType(): void
    {
        $list = new SortedLinkedList(ValueType::String);

        self::assertSame(ValueType::String, $list->getValueType());

        $list->insert('hello');
        self::assertSame(['hello'], $list->toArray());
    }

    #[Test]
    public function preDeclaredTypeRejectsWrongType(): void
    {
        $list = new SortedLinkedList(ValueType::Integer);

        $this->expectException(TypeMismatchException::class);
        $list->insert('string-into-int-list');
    }

    // ---------------------------------------------------------------
    // Factory method: of()
    // ---------------------------------------------------------------

    #[Test]
    public function ofCreatesIntListFromValues(): void
    {
        $list = SortedLinkedList::of(3, 1, 2);

        self::assertSame(ValueType::Integer, $list->getValueType());
        self::assertSame([1, 2, 3], $list->toArray());
    }

    #[Test]
    public function ofCreatesStringListFromValues(): void
    {
        $list = SortedLinkedList::of('cherry', 'apple', 'banana');

        self::assertSame(ValueType::String, $list->getValueType());
        self::assertSame(['apple', 'banana', 'cherry'], $list->toArray());
    }

    #[Test]
    public function ofRejectsMixedTypes(): void
    {
        $this->expectException(TypeMismatchException::class);
        SortedLinkedList::of(1, 'two', 3);
    }

    #[Test]
    public function ofWithNoValuesReturnsEmptyUntypedList(): void
    {
        $list = SortedLinkedList::of();

        self::assertTrue($list->isEmpty());
        self::assertNull($list->getValueType());
    }

    // ---------------------------------------------------------------
    // Sorting behavior (integers)
    // ---------------------------------------------------------------

    #[Test]
    public function sortsIntegersCorrectly(): void
    {
        $list = new SortedLinkedList();
        $list->insert(42);
        $list->insert(7);
        $list->insert(15);
        $list->insert(-3);
        $list->insert(100);

        self::assertSame([-3, 7, 15, 42, 100], $list->toArray());
    }

    #[Test]
    public function sortsStringsCorrectly(): void
    {
        $list = new SortedLinkedList();
        $list->insert('cherry');
        $list->insert('apple');
        $list->insert('banana');

        self::assertSame(['apple', 'banana', 'cherry'], $list->toArray());
    }

    // ---------------------------------------------------------------
    // Core operations
    // ---------------------------------------------------------------

    #[Test]
    public function containsFindsInsertedValue(): void
    {
        $list = SortedLinkedList::of(10, 20, 30);

        self::assertTrue($list->contains(20));
        self::assertFalse($list->contains(99));
    }

    #[Test]
    public function removeDeletesFirstOccurrence(): void
    {
        $list = SortedLinkedList::of(1, 2, 2, 3);

        self::assertTrue($list->remove(2));
        self::assertSame([1, 2, 3], $list->toArray());
    }

    #[Test]
    public function firstAndLastWork(): void
    {
        $list = SortedLinkedList::of(5, 1, 9);

        self::assertSame(1, $list->first());
        self::assertSame(9, $list->last());
    }

    #[Test]
    public function firstThrowsOnEmpty(): void
    {
        $this->expectException(EmptyListException::class);
        new SortedLinkedList()->first();
    }

    #[Test]
    public function lastThrowsOnEmpty(): void
    {
        $this->expectException(EmptyListException::class);
        new SortedLinkedList()->last();
    }

    #[Test]
    public function clearResetsListAndPreservesType(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);
        $list->clear();

        self::assertTrue($list->isEmpty());
        // Type is preserved after clear -- list remembers it holds ints.
        self::assertSame(ValueType::Integer, $list->getValueType());
    }

    // ---------------------------------------------------------------
    // Iteration & serialization
    // ---------------------------------------------------------------

    #[Test]
    public function iterationWorksCorrectly(): void
    {
        $list = SortedLinkedList::of(3, 1, 2);
        $result = [];

        foreach ($list as $value) {
            $result[] = $value;
        }

        self::assertSame([1, 2, 3], $result);
    }

    #[Test]
    public function countAndSizeWork(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);

        self::assertCount(3, $list);
        self::assertSame(3, $list->size);
    }

    #[Test]
    public function jsonEncodeWorks(): void
    {
        $list = SortedLinkedList::of(3, 1, 2);

        self::assertSame('[1,2,3]', json_encode($list, JSON_THROW_ON_ERROR));
    }

    #[Test]
    public function toStringForIntegers(): void
    {
        $list = SortedLinkedList::of(3, 1, 2);

        self::assertSame('SortedLinkedList<integer>[1, 2, 3]', (string) $list);
    }

    #[Test]
    public function toStringForStrings(): void
    {
        $list = SortedLinkedList::of('b', 'a');

        self::assertSame('SortedLinkedList<string>["a", "b"]', (string) $list);
    }

    #[Test]
    public function toStringForEmptyUntypedList(): void
    {
        $list = new SortedLinkedList();

        self::assertSame('SortedLinkedList<unknown>[]', (string) $list);
    }

    // ---------------------------------------------------------------
    // Filter preserves type
    // ---------------------------------------------------------------

    #[Test]
    public function filterPreservesDetectedType(): void
    {
        $list = SortedLinkedList::of(1, 2, 3, 4, 5);

        $even = $list->filter(static fn (int|string $v): bool => is_int($v) && $v % 2 === 0);

        self::assertInstanceOf(SortedLinkedList::class, $even);
        self::assertSame(ValueType::Integer, $even->getValueType());
        self::assertSame([2, 4], $even->toArray());
    }

    #[Test]
    public function filterToEmptyPreservesType(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);

        $none = $list->filter(static fn (int|string $v): bool => false);

        self::assertTrue($none->isEmpty());
        self::assertSame(ValueType::Integer, $none->getValueType());
    }

    // ---------------------------------------------------------------
    // Merge preserves type
    // ---------------------------------------------------------------

    #[Test]
    public function mergePreservesType(): void
    {
        $a = SortedLinkedList::of(1, 3, 5);
        $b = SortedLinkedList::of(2, 4, 6);

        $merged = $a->merge($b);

        self::assertInstanceOf(SortedLinkedList::class, $merged);
        self::assertSame(ValueType::Integer, $merged->getValueType());
        self::assertSame([1, 2, 3, 4, 5, 6], $merged->toArray());
    }

    #[Test]
    public function mergeRejectsIncompatibleTypes(): void
    {
        $ints = SortedLinkedList::of(1, 2);
        $strings = SortedLinkedList::of('a', 'b');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot merge');

        $ints->merge($strings);
    }

    #[Test]
    public function mergeWithEmptyUntypedList(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);
        $empty = new SortedLinkedList();

        $merged = $list->merge($empty);

        self::assertSame([1, 2, 3], $merged->toArray());
        self::assertSame(ValueType::Integer, $merged->getValueType());
    }

    #[Test]
    public function mergeTwoEmptyUntypedLists(): void
    {
        $a = new SortedLinkedList();
        $b = new SortedLinkedList();

        $merged = $a->merge($b);

        self::assertTrue($merged->isEmpty());
        self::assertNull($merged->getValueType());
    }

    // ---------------------------------------------------------------
    // Duplicates
    // ---------------------------------------------------------------

    #[Test]
    public function duplicatesAreAllowed(): void
    {
        $list = SortedLinkedList::of(5, 5, 5);

        self::assertCount(3, $list);
        self::assertSame([5, 5, 5], $list->toArray());
    }

    // ---------------------------------------------------------------
    // Edge cases
    // ---------------------------------------------------------------

    #[Test]
    public function emptyListOperations(): void
    {
        $list = new SortedLinkedList();

        self::assertTrue($list->isEmpty());
        self::assertSame([], $list->toArray());
        self::assertSame(0, $list->count());
        self::assertFalse($list->remove(42));
        self::assertFalse($list->contains('anything'));
    }

    #[Test]
    public function singleInsertAndRemove(): void
    {
        $list = new SortedLinkedList();
        $list->insert(42);

        self::assertSame(42, $list->first());
        self::assertSame(42, $list->last());

        $list->remove(42);

        self::assertTrue($list->isEmpty());
        // Type is still remembered
        self::assertSame(ValueType::Integer, $list->getValueType());
    }

    // ---------------------------------------------------------------
    // Wrong-type contains/remove return false (not throw)
    // ---------------------------------------------------------------

    #[Test]
    public function containsReturnsFalseForWrongType(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);

        self::assertFalse($list->contains('2'));
        self::assertFalse($list->contains('hello'));
    }

    #[Test]
    public function removeReturnsFalseForWrongType(): void
    {
        $list = SortedLinkedList::of(1, 2, 3);

        self::assertFalse($list->remove('2'));
        self::assertCount(3, $list);
    }

    #[Test]
    public function containsOnUntypedEmptyListDoesNotLockType(): void
    {
        $list = new SortedLinkedList();

        self::assertFalse($list->contains(42));
        self::assertNull($list->getValueType());

        // Can still insert a string -- type wasn't locked by contains()
        $list->insert('hello');
        self::assertSame(ValueType::String, $list->getValueType());
    }
}
