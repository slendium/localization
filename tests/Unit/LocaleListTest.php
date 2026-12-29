<?php

namespace Slendium\LocalizationTests\Unit;

use LogicException;
use OutOfBoundsException;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Locale;
use Slendium\Localization\LocaleList;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(LocaleList::class)]
final class LocaleListTest extends TestCase {

	/** @return iterable<array{ 0: string, 1: list<string> }> */
	public static function getAcceptLanguageCases(): iterable {
		yield [ 'nl, en', [ 'nl', 'en' ] ];
		yield [ 'nl;q=.4, en-US', [ 'en_US', 'nl' ] ];
		yield [ 'nl;q=.6, en-US ; q=0.5', [ 'nl', 'en_US' ] ];
		yield [ 'ru , en;q=.1', [ 'ru', 'en' ] ];
		yield [ 'nl ; q=.5, en, fy; q=.8', [ 'en', 'fy', 'nl' ] ];
	}

	/** @param list<string> $expected */
	#[Test, DataProvider('getAcceptLanguageCases')]
	public function fromHttpAcceptLanguage_shouldProduceExpectedResult(string $accept, array $expected): void {
		$result = LocaleList::fromHttpAcceptLanguage($accept)
			|> \iterator_to_array(?, preserve_keys: false)
			|> \array_map(\strval(?), ?);

		$this->assertSame($expected, $result);
	}

	#[Test]
	public function fromIterable_shouldIgnoreAllKeysInTheIterable(): void {
		$expectedCount = 3;

		$result = LocaleList::fromIterable(self::generateDefaultLocales($expectedCount));

		$this->assertSame($expectedCount, \count($result));
	}

	#[Test]
	public function offsetExists_shouldReturnExpectedValue(): void {
		$locales = [ Locale::default() ];

		$sut = new LocaleList($locales);

		$this->assertTrue($sut->offsetExists(0));
		$this->assertFalse($sut->offsetExists(1));
	}

	#[Test]
	public function offsetGet_shouldReturnExpectedValue(): void {
		$default = Locale::default();

		$sut = new LocaleList([ $default ]);

		$this->assertSame($default, $sut->offsetGet(0));
	}

	#[Test]
	public function offsetGet_shouldThrow_whenRequestingOffsetBeyondCount(): void {
		$count = 2;
		$sut = LocaleList::fromIterable(self::generateDefaultLocales($count));

		$this->expectException(OutOfBoundsException::class);

		$sut->offsetGet($count);
	}

	#[Test]
	public function offsetSet_shouldThrow(): void {
		// Arrange
		$sut = new LocaleList([ ]);

		// Assert
		$this->expectException(LogicException::class);

		// Act
		$sut->offsetSet(0, Locale::default());
	}

	#[Test]
	public function offsetUnset_shouldThrow(): void {
		// Arrange
		$sut = new LocaleList([ ]);

		// Assert
		$this->expectException(LogicException::class);

		// Act
		$sut->offsetUnset(0);
	}

	/**
	 * @param int<0,max> $count
	 * @return iterable<0, Locale>
	 */
	private static function generateDefaultLocales(int $count): iterable {
		for ($i = 0; $i < $count; $i += 1) {
			yield 0 => Locale::default();
		}
	}

}
