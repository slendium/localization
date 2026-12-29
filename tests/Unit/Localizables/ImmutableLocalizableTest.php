<?php

namespace Slendium\LocalizationTests\Unit;

use Throwable;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Common\LocaleMap;
use Slendium\Localization\Locale;
use Slendium\Localization\LocaleList;
use Slendium\Localization\Localizables\ImmutableLocalizable;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(LocaleMap::class)]
#[CoversClass(ImmutableLocalizable::class)]
final class ImmutableLocalizableTest extends TestCase {

	public static function getOffsetCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$sut = ImmutableLocalizable::fromStringMap([ 'nl' => 1 ]);
		yield [ $sut, new Locale('nl'), 1 ];
		yield [ $sut, new Locale('en'), null ];
		yield [ $sut, new LocaleList([ new Locale('en'), new Locale('nl') ]), 1 ];
		yield [ $sut, new LocaleList([ new Locale('uk'), new Locale('ru') ]), null ];
	}

	/** @param ImmutableLocalizable<mixed> $sut */
	#[Test, DataProvider('getOffsetCases')]
	public function offsetExists_shouldReturnExpectedResult(ImmutableLocalizable $sut, Locale|LocaleList $offset, mixed $expected): void {
		$this->assertSame($expected !== null, isset($sut[$offset]));
	}

	/** @param ImmutableLocalizable<mixed> $sut */
	#[Test, DataProvider('getOffsetCases')]
	public function offsetGet_shouldReturnExpectedResult(ImmutableLocalizable $sut, Locale|LocaleList $offset, mixed $expected): void {
		$this->assertSame($expected, $sut[$offset]);
	}

	#[Test]
	public function offsetSet_shouldThrow(): void {
		$sut = ImmutableLocalizable::fromStringMap([ 'nl' => 3 ]);

		$this->expectException(Throwable::class);

		$sut->offsetSet(new Locale('fy'), 1);
	}

	#[Test]
	public function offsetUnset_shouldThrow(): void {
		$sut = ImmutableLocalizable::fromStringMap([ 'nl' => 3 ]);

		$this->expectException(Throwable::class);

		$sut->offsetUnset(new Locale('nl'));
	}

	#[Test]
	public function getIterator_shouldMatchConstructorIterable(): void {
		// Arrange
		$locale1 = new Locale('nl');
		$locale2 = new Locale('en');
		$sut = ImmutableLocalizable::fromLocaleMap($this->createLocaleIterable($locale1, 1, $locale2, 2));

		// Act
		$iterations = 0;
		foreach ($sut as $locale => $value) {
			// Assert
			if ($locale === $locale1) { $this->assertSame(1, $value); }
			if ($locale === $locale2) { $this->assertSame(2, $value); }
			$iterations += 1;
		}
		$this->assertSame(2, $iterations);
	}

	/** @return iterable<Locale, mixed> */
	private function createLocaleIterable(Locale $loc1, mixed $val1, Locale $loc2, mixed $val2): iterable {
		yield $loc1 => $val1;
		yield $loc2 => $val2;
	}

}
