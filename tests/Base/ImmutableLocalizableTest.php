<?php

namespace Slendium\LocalizationTests;

use Throwable;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Base\ImmutableLocalizable;
use Slendium\Localization\Base\Locale;
use Slendium\Localization\Base\LocaleList;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(ImmutableLocalizable::class)]
final class ImmutableLocalizableTest extends TestCase {

	public static function getOffsetCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$sut = ImmutableLocalizable::fromMap([ 'nl' => 1 ]);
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
		$sut = ImmutableLocalizable::fromMap([ 'nl' => 3 ]);

		$this->expectException(Throwable::class);

		$sut[new Locale('fy')] = 1;
	}

	#[Test]
	public function offsetUnset_shouldThrow(): void {
		$sut = ImmutableLocalizable::fromMap([ 'nl' => 3 ]);

		$this->expectException(Throwable::class);

		$sut[new Locale('fy')] = 1;
	}

	#[Test]
	public function getIterator_shouldMatchConstructorIterable(): void {
		// Arrange
		$locale1 = new Locale('nl');
		$locale2 = new Locale('en');
		$sut = new ImmutableLocalizable($this->createLocaleIterable($locale1, 1, $locale2, 2));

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

	#[Test]
	public function withFallback_shouldCreateNewLocalizableWithGivenFallback(): void {
		$sut = new ImmutableLocalizable([ ]);

		$result = $sut->withFallback(1);

		$this->assertNull($sut->fallback);
		$this->assertSame(1, $result->fallback);
		$this->assertNotSame($sut, $result);
	}

	/** @return iterable<Locale, mixed> */
	private function createLocaleIterable(Locale $loc1, mixed $val1, Locale $loc2, mixed $val2): iterable {
		yield $loc1 => $val1;
		yield $loc2 => $val2;
	}

}
