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

#[CoversClass(StringSortedLinkedList::class)]
#[CoversClass(AbstractSortedLinkedList::class)]
final class StringSortedLinkedListTest extends TestCase
{
    /** @use SortedLinkedListTestTrait<string> */
    use SortedLinkedListTestTrait;

    /**
     * @return StringSortedLinkedList
     */
    protected function createList(): AbstractSortedLinkedList
    {
        return new StringSortedLinkedList();
    }

    /**
     * @return list<string>
     */
    protected function getSampleValues(): array
    {
        return ['apple', 'banana', 'cherry', 'date', 'elderberry'];
    }

    protected function getInvalidTypeValue(): int
    {
        return 42;
    }

    #[Test]
    public function valueTypeIsString(): void
    {
        $list = new StringSortedLinkedList();

        self::assertSame(ValueType::String, $list->getValueType());
    }

    #[Test]
    public function rejectsIntValue(): void
    {
        $list = new StringSortedLinkedList();

        $this->expectException(TypeMismatchException::class);
        $this->expectExceptionMessage('Expected value of type "string"');

        /** @phpstan-ignore argument.type */
        $list->insert(123);
    }

    #[Test]
    public function sortsLexicographically(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('banana');
        $list->insert('apple');
        $list->insert('cherry');

        self::assertSame(['apple', 'banana', 'cherry'], $list->toArray());
    }

    #[Test]
    public function handlesEmptyString(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('b');
        $list->insert('');
        $list->insert('a');

        self::assertSame(['', 'a', 'b'], $list->toArray());
        self::assertTrue($list->contains(''));
    }

    #[Test]
    public function handlesCaseSensitiveSorting(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('Banana');
        $list->insert('apple');
        $list->insert('cherry');

        // Uppercase comes before lowercase in ASCII/UTF-8
        self::assertSame(['Banana', 'apple', 'cherry'], $list->toArray());
    }

    #[Test]
    public function handlesUnicodeStrings(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('naïve');
        $list->insert('café');
        $list->insert('ångström');

        // strcmp() compares bytes, so order follows UTF-8 byte values:
        // 'c' (0x63) < 'n' (0x6E) < 'å' (0xC3 0xA5)
        self::assertSame(['café', 'naïve', 'ångström'], $list->toArray());
    }

    #[Test]
    public function handlesSpecialCharacters(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('hello world');
        $list->insert('hello!');
        $list->insert('hello');

        // Space (0x20) < ! (0x21) < w (0x77) when comparing at the position
        self::assertSame(['hello', 'hello world', 'hello!'], $list->toArray());
    }

    #[Test]
    public function firstReturnsString(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('test');

        $first = $list->first();

        self::assertSame('test', $first);
    }

    #[Test]
    public function lastReturnsString(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('test');

        $last = $list->last();

        self::assertSame('test', $last);
    }

    #[Test]
    public function filterPreservesType(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('apple');
        $list->insert('avocado');
        $list->insert('banana');
        $list->insert('apricot');

        $startsWithA = $list->filter(
            static fn (int|string $v): bool => str_starts_with((string) $v, 'a'),
        );

        self::assertInstanceOf(StringSortedLinkedList::class, $startsWithA);
        self::assertSame(['apple', 'apricot', 'avocado'], $startsWithA->toArray());
    }

    #[Test]
    public function mergePreservesType(): void
    {
        $a = new StringSortedLinkedList();
        $a->insert('apple');
        $a->insert('cherry');

        $b = new StringSortedLinkedList();
        $b->insert('banana');
        $b->insert('date');

        $merged = $a->merge($b);

        self::assertInstanceOf(StringSortedLinkedList::class, $merged);
        self::assertSame(['apple', 'banana', 'cherry', 'date'], $merged->toArray());
    }

    #[Test]
    public function toStringShowsQuotedStrings(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('b');
        $list->insert('a');

        self::assertSame('SortedLinkedList<string>["a", "b"]', (string) $list);
    }

    #[Test]
    public function handlesDuplicateStrings(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('hello');
        $list->insert('hello');
        $list->insert('world');
        $list->insert('hello');

        self::assertSame(['hello', 'hello', 'hello', 'world'], $list->toArray());
        self::assertCount(4, $list);

        // Remove one occurrence
        $list->remove('hello');
        self::assertSame(['hello', 'hello', 'world'], $list->toArray());
    }

    #[Test]
    public function handlesNumericStrings(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('10');
        $list->insert('2');
        $list->insert('1');

        // Lexicographic: "1" < "10" < "2"
        self::assertSame(['1', '10', '2'], $list->toArray());
    }

    #[Test]
    public function mergeRejectsIncompatibleListType(): void
    {
        $stringList = new StringSortedLinkedList();
        $stringList->insert('a');

        $intList = new IntSortedLinkedList();
        $intList->insert(1);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot merge');

        /** @phpstan-ignore argument.type */
        $stringList->merge($intList);
    }

    #[Test]
    public function toStringEscapesQuotesInValues(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('say "hello"');

        self::assertSame('SortedLinkedList<string>["say \"hello\""]', (string) $list);
    }

    #[Test]
    public function containsReturnsFalseForWrongType(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('apple');
        $list->insert('banana');

        /** @phpstan-ignore argument.type */
        self::assertFalse($list->contains(42));
    }

    #[Test]
    public function removeReturnsFalseForWrongType(): void
    {
        $list = new StringSortedLinkedList();
        $list->insert('apple');
        $list->insert('banana');

        /** @phpstan-ignore argument.type */
        self::assertFalse($list->remove(42));
    }
}
