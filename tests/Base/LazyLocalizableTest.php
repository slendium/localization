<?php

namespace Slendium\LocalizationTests;

use Throwable;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Base\LazyLocalizable;
use Slendium\Localization\Base\Locale;
use Slendium\Localization\Base\LocaleList;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(LazyLocalizable::class)]
final class LazyLocalizableTest extends TestCase {

	public static function getOffsetCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$sut = LazyLocalizable::create((function () { yield new Locale('nl') => 1; })());
		yield [ $sut, new Locale('nl'), 1 ];
		yield [ $sut, new Locale('en'), null ];
		yield [ $sut, new LocaleList([ new Locale('en'), new Locale('nl') ]), 1 ];
		yield [ $sut, new LocaleList([ new Locale('uk'), new Locale('ru') ]), null ];
	}

	/** @param LazyLocalizable<mixed> $sut */
	#[Test, DataProvider('getOffsetCases')]
	public function offsetExists_shouldReturnExpectedResult(LazyLocalizable $sut, Locale|LocaleList $offset, mixed $expected): void {
		$this->assertSame($expected !== null, isset($sut[$offset]));
	}

	/** @param LazyLocalizable<mixed> $sut */
	#[Test, DataProvider('getOffsetCases')]
	public function offsetGet_shouldReturnExpectedResult(LazyLocalizable $sut, Locale|LocaleList $offset, mixed $expected): void {
		$this->assertSame($expected, $sut[$offset]);
	}

	#[Test]
	public function offsetSet_shouldThrow(): void {
		$sut = new LazyLocalizable(self::createEmptyIterable());

		$this->expectException(Throwable::class);

		$sut[new Locale('fy')] = 1;
	}

	#[Test]
	public function offsetUnset_shouldThrow(): void {
		$sut = new LazyLocalizable(self::createEmptyIterable());

		$this->expectException(Throwable::class);

		$sut[new Locale('fy')] = 1;
	}

	#[Test]
	public function getIterator_shouldMatchConstructorIterable(): void {
		// Arrange
		$locale1 = new Locale('nl');
		$locale2 = new Locale('en');
		$sut = new LazyLocalizable(self::createLocaleIterable($locale1, 1, $locale2, 2));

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
	public function withFallback_shouldNotTriggerIteration(): void {
		$called = 0;
		$sut = new LazyLocalizable((function () use (&$called) {
			$called += 1;
			yield new Locale('fy') => 1;
		})());

		$result = $sut->withFallback(2);

		$this->assertSame(0, $called);
		$this->assertNull($sut->fallback);
		$this->assertSame(2, $result->fallback);
		$this->assertNotSame($sut, $result);
	}

	#[Test]
	public function offsetExists_shouldTriggerIteration(): void {
		// Arrange
		$called = 0;
		$generator = (function () use (&$called): iterable {
			$called += 1;
			yield new Locale('fy') => 1;
		})();
		$sut = new LazyLocalizable($generator);

		// Assert
		$this->assertSame(0, $called);

		// Act
		isset($sut[new Locale('fy')]);
		isset($sut[new Locale('nl')]);

		// Assert
		$this->assertSame(1, $called);
	}

	#[Test]
	public function offsetGet_shouldTriggerIteration(): void {
		// Arrange
		$called = 0;
		$generator = (function () use (&$called): iterable {
			$called += 1;
			yield new Locale('fy') => 1;
		})();
		$sut = new LazyLocalizable($generator);

		// Assert
		$this->assertSame(0, $called);

		// Act
		$sut[new Locale('fy')];
		$sut[new Locale('nl')];

		// Assert
		$this->assertSame(1, $called);
	}

	#[Test]
	public function getIterator_shouldTriggerIteration(): void {
		// Arrange
		$called = 0;
		$generator = (function () use (&$called): iterable {
			$called += 1;
			yield new Locale('fy') => 1;
		})();
		$sut = new LazyLocalizable($generator);

		// Assert
		$this->assertSame(0, $called);

		// Act
		foreach ($sut as $item) { }
		foreach ($sut as $item) { }

		// Assert
		$this->assertSame(1, $called);
	}

	/** @return iterable<Locale, mixed> */
	private static function createLocaleIterable(Locale $loc1, mixed $val1, Locale $loc2, mixed $val2): iterable {
		yield $loc1 => $val1;
		yield $loc2 => $val2;
	}

	/** @return iterable<Locale, mixed> */
	private static function createEmptyIterable(): iterable {
		return [ ];
	}

}
