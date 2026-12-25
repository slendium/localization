<?php

namespace Slendium\LocalizationTests\Base;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Base\LocaleList;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(LocaleList::class)]
final class LocaleListTest extends TestCase {

	public static function getAcceptLanguageCases(): iterable { // @phpstan-ignore missingType.iterableValue
		yield [ 'nl, en', [ 'nl', 'en' ] ];
		yield [ 'nl;q=.4, en-US', [ 'en_US', 'nl' ] ];
		yield [ 'nl;q=.6, en-US ; q=0.5', [ 'nl', 'en_US' ] ];
		yield [ 'ru , en;q=.1', [ 'ru', 'en' ] ];
		yield [ 'nl ; q=.5, en, fy; q=.8', [ 'en', 'fy', 'nl' ] ];
	}

	/** @param list<string> $expected */
	#[DataProvider('getAcceptLanguageCases')]
	public function test_fromHttpAcceptLanguage(string $accept, array $expected): void {
		// Arrange
		$sut = LocaleList::fromHttpAcceptLanguage($accept);

		// Act
		$result = \iterator_to_array($sut, preserve_keys: false)
			|> \array_map(\strval(...), ?);

		// Assert
		$this->assertSame($expected, $result);
	}

}
