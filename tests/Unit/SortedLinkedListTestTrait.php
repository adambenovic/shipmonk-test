<?php

declare(strict_types=1);

namespace AdamBenovic\SortedLinkedList\Tests\Unit;

use AdamBenovic\SortedLinkedList\AbstractSortedLinkedList;
use AdamBenovic\SortedLinkedList\Exception\EmptyListException;
use AdamBenovic\SortedLinkedList\Exception\TypeMismatchException;
use PHPUnit\Framework\Attributes\Test;

/**
 * Shared behavioral tests for all sorted linked list implementations.
 *
 * Test classes using this trait must implement {@see createList()} and {@see getSampleValues()}.
 *
 * @template T of int|string
 */
trait SortedLinkedListTestTrait
{
    /**
     * Creates a new empty sorted linked list instance.
     *
     * @return AbstractSortedLinkedList<T>
     */
    abstract protected function createList(): AbstractSortedLinkedList;

    /**
     * Returns an array of sample values in their expected sorted order.
     *
     * At least 5 values should be returned for meaningful tests.
     *
     * @return list<T>
     */
    abstract protected function getSampleValues(): array;

    /**
     * Returns a value of the wrong type for this list (to test type rejection).
     */
    abstract protected function getInvalidTypeValue(): int|string;

    #[Test]
    public function newListIsEmpty(): void
    {
        $list = $this->createList();

        self::assertTrue($list->isEmpty());
        self::assertCount(0, $list);
        self::assertSame([], $list->toArray());
    }

    #[Test]
    public function insertMaintainsSortedOrder(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        // Insert in reverse order
        foreach (array_reverse($values) as $value) {
            $list->insert($value);
        }

        self::assertSame($values, $list->toArray());
    }

    #[Test]
    public function insertInRandomOrder(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        // Insert middle, first, last, rest
        $mid = (int) (count($values) / 2);
        $list->insert($values[$mid]);
        $list->insert($values[0]);
        $list->insert($values[count($values) - 1]);

        for ($i = 1; $i < count($values); $i++) {
            if ($i !== $mid && $i !== count($values) - 1) {
                $list->insert($values[$i]);
            }
        }

        self::assertSame($values, $list->toArray());
    }

    #[Test]
    public function insertDuplicateValues(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();
        $duplicate = $values[0];

        $list->insert($duplicate);
        $list->insert($duplicate);
        $list->insert($duplicate);

        self::assertCount(3, $list);
        self::assertSame([$duplicate, $duplicate, $duplicate], $list->toArray());
    }

    #[Test]
    public function containsReturnsTrueForExistingValue(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        foreach ($values as $value) {
            self::assertTrue($list->contains($value), sprintf('List should contain %s', var_export($value, true)));
        }
    }

    #[Test]
    public function containsReturnsFalseForMissingValue(): void
    {
        $list = $this->createList();

        self::assertFalse($list->contains($this->getSampleValues()[0]));
    }

    #[Test]
    public function removeExistingValue(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $removed = $list->remove($values[0]);

        self::assertTrue($removed);
        self::assertCount(count($values) - 1, $list);
        self::assertFalse($list->contains($values[0]));
    }

    #[Test]
    public function removeNonExistingValueReturnsFalse(): void
    {
        $list = $this->createList();

        self::assertFalse($list->remove($this->getSampleValues()[0]));
    }

    #[Test]
    public function removeFromEmptyListReturnsFalse(): void
    {
        $list = $this->createList();

        self::assertFalse($list->remove($this->getSampleValues()[0]));
    }

    #[Test]
    public function removeOnlyFirstOccurrenceOfDuplicate(): void
    {
        $list = $this->createList();
        $value = $this->getSampleValues()[0];

        $list->insert($value);
        $list->insert($value);
        $list->insert($value);

        $list->remove($value);

        self::assertCount(2, $list);
        self::assertTrue($list->contains($value));
    }

    #[Test]
    public function firstReturnsSmallestValue(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach (array_reverse($values) as $value) {
            $list->insert($value);
        }

        self::assertSame($values[0], $list->first());
    }

    #[Test]
    public function firstThrowsOnEmptyList(): void
    {
        $list = $this->createList();

        $this->expectException(EmptyListException::class);
        $list->first();
    }

    #[Test]
    public function lastReturnsLargestValue(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        self::assertSame($values[count($values) - 1], $list->last());
    }

    #[Test]
    public function lastThrowsOnEmptyList(): void
    {
        $list = $this->createList();

        $this->expectException(EmptyListException::class);
        $list->last();
    }

    #[Test]
    public function clearRemovesAllElements(): void
    {
        $list = $this->createList();

        foreach ($this->getSampleValues() as $value) {
            $list->insert($value);
        }

        $list->clear();

        self::assertTrue($list->isEmpty());
        self::assertCount(0, $list);
        self::assertSame([], $list->toArray());
    }

    #[Test]
    public function countReflectsInsertionsAndRemovals(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        self::assertSame(0, $list->count());

        $list->insert($values[0]);
        self::assertSame(1, $list->count());

        $list->insert($values[1]);
        self::assertSame(2, $list->count());

        $list->remove($values[0]);
        self::assertSame(1, $list->count());
    }

    #[Test]
    public function sizePropertyMatchesCount(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        self::assertSame($list->count(), $list->size);
    }

    #[Test]
    public function iterationYieldsValuesInSortedOrder(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach (array_reverse($values) as $value) {
            $list->insert($value);
        }

        $iterated = [];

        foreach ($list as $index => $value) {
            $iterated[$index] = $value;
        }

        self::assertSame($values, array_values($iterated));

        // Keys should be sequential integers starting from 0
        self::assertSame(range(0, count($values) - 1), array_keys($iterated));
    }

    #[Test]
    public function jsonSerializeReturnsArray(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $json = json_encode($list, JSON_THROW_ON_ERROR);
        /** @var list<T> $decoded */
        $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        self::assertSame($values, $decoded);
    }

    #[Test]
    public function toStringReturnsReadableRepresentation(): void
    {
        $list = $this->createList();

        $string = (string) $list;

        self::assertStringContainsString('SortedLinkedList<', $string);
        self::assertStringContainsString('[]', $string);
    }

    #[Test]
    public function filterReturnsNewFilteredList(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $first = $values[0];
        $filtered = $list->filter(static fn (int|string $v): bool => $v === $first);

        self::assertNotSame($list, $filtered);
        self::assertCount(1, $filtered);
        self::assertSame([$first], $filtered->toArray());

        // Original list is unchanged
        self::assertCount(count($values), $list);
    }

    #[Test]
    public function filterReturnsEmptyListWhenNothingMatches(): void
    {
        $list = $this->createList();

        foreach ($this->getSampleValues() as $value) {
            $list->insert($value);
        }

        $filtered = $list->filter(static fn (int|string $v): bool => false);

        self::assertTrue($filtered->isEmpty());
    }

    #[Test]
    public function mergeCombinesTwoSortedLists(): void
    {
        $list1 = $this->createList();
        $list2 = $this->createList();
        $values = $this->getSampleValues();

        // Split values between two lists
        foreach ($values as $i => $value) {
            if ($i % 2 === 0) {
                $list1->insert($value);
            } else {
                $list2->insert($value);
            }
        }

        $merged = $list1->merge($list2);

        self::assertSame($values, $merged->toArray());
        self::assertCount(count($values), $merged);

        // Originals unchanged
        self::assertNotSame($list1, $merged);
        self::assertNotSame($list2, $merged);
    }

    #[Test]
    public function mergeWithEmptyList(): void
    {
        $list = $this->createList();
        $empty = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $merged = $list->merge($empty);

        self::assertSame($values, $merged->toArray());
    }

    #[Test]
    public function mergeEmptyWithPopulatedList(): void
    {
        $empty = $this->createList();
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $merged = $empty->merge($list);

        self::assertSame($values, $merged->toArray());
    }

    #[Test]
    public function insertWrongTypeThrowsException(): void
    {
        $list = $this->createList();

        $this->expectException(TypeMismatchException::class);
        /** @phpstan-ignore argument.type */
        $list->insert($this->getInvalidTypeValue());
    }

    #[Test]
    public function singleElementOperations(): void
    {
        $list = $this->createList();
        $value = $this->getSampleValues()[0];

        $list->insert($value);

        self::assertFalse($list->isEmpty());
        self::assertCount(1, $list);
        self::assertSame($value, $list->first());
        self::assertSame($value, $list->last());
        self::assertTrue($list->contains($value));
        self::assertSame([$value], $list->toArray());

        self::assertTrue($list->remove($value));
        self::assertTrue($list->isEmpty());
    }

    #[Test]
    public function largeNumberOfInsertions(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        // Insert each value 100 times
        for ($i = 0; $i < 100; $i++) {
            foreach ($values as $value) {
                $list->insert($value);
            }
        }

        $expected = count($values) * 100;
        self::assertCount($expected, $list);

        // Verify sorted order
        $array = $list->toArray();
        $previous = $array[0];

        for ($i = 1; $i < count($array); $i++) {
            self::assertTrue(
                $array[$i] >= $previous,
                sprintf('Values not sorted: %s comes after %s', var_export($array[$i], true), var_export($previous, true)),
            );
            $previous = $array[$i];
        }
    }

    #[Test]
    public function removeMiddleElement(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $middleIndex = (int) (count($values) / 2);
        $middleValue = $values[$middleIndex];

        self::assertTrue($list->remove($middleValue));
        self::assertFalse($list->contains($middleValue));

        $expected = array_values(array_filter($values, static fn (int|string $v): bool => $v !== $middleValue));
        self::assertSame($expected, $list->toArray());
    }

    #[Test]
    public function removeLastElement(): void
    {
        $list = $this->createList();
        $values = $this->getSampleValues();

        foreach ($values as $value) {
            $list->insert($value);
        }

        $lastValue = $values[count($values) - 1];
        self::assertTrue($list->remove($lastValue));

        $expected = array_slice($values, 0, -1);
        self::assertSame($expected, $list->toArray());
    }
}
