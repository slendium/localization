<?php

namespace Slendium\LocalizationTests\Unit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Locale;
use Slendium\LocalizationTests\StringableObject;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(Locale::class)]
final class LocaleTest extends TestCase {

	public static function parseSuccessCases(): iterable { // @phpstan-ignore missingType.iterableValue
		$cases = [
			'en' => new Locale('en'),
			'fy_NL' => new Locale('fy', 'NL'),
			'sr_Cyrl_RS' => new Locale('sr', 'RS', 'Cyrl'),
			'sl_rozaj_biske' => new Locale('sl', null, null, [ 'ROZAJ', 'BISKE' ]),
		];

		foreach ($cases as $case => $result) {
			yield [ $case, $result ];
			yield [ \str_replace('_', '-', $case), $result ];
		}
	}

	#[Test, DataProvider('parseSuccessCases')]
	public function parse_shouldProduceExpectedResult_whenInputValid(string $input, Locale $expectedResult): void {
		$result = Locale::parse($input);

		$this->assertNotNull($result);
		$this->assertSame($result->language, $expectedResult->language);
		$this->assertSame($result->region, $expectedResult->region);
		$this->assertSame($result->script, $expectedResult->script);
		$this->assertEqualsCanonicalizing($result->variants, $expectedResult->variants);
	}

	#[Test]
	public function fromMixed_shouldReturnSameInstance(): void {
		$locale = new Locale('en');

		$result = Locale::fromMixed($locale);

		$this->assertSame($locale, $result);
	}

	#[Test]
	public function fromMixed_shouldParse_whenStringGiven(): void {
		$expectedLanguage = 'en';
		$expectedRegion = 'US';
		$locale = "{$expectedLanguage}_{$expectedRegion}";

		$result = Locale::fromMixed($locale);

		$this->assertNotNull($result);
		$this->assertSame($expectedLanguage, $result->language);
		$this->assertSame($expectedRegion, $result->region);
	}

	#[Test]
	public function fromMixed_shouldParse_whenStringableGiven(): void {
		$expectedLanguage = 'nl';
		$expectedRegion = 'BE';
		$locale = "{$expectedLanguage}_{$expectedRegion}";

		$result = Locale::fromMixed(new StringableObject($locale));

		$this->assertNotNull($result);
		$this->assertSame($expectedLanguage, $result->language);
		$this->assertSame($expectedRegion, $result->region);
	}

	#[Test]
	public function fromMixed_shouldReturnNull_whenInvalidStringGiven(): void {
		$result = Locale::fromMixed('_US');

		$this->assertNull($result);
	}

	#[Test]
	public function default_shouldNotThrow(): void {
		$this->expectNotToPerformAssertions();

		(void)Locale::default();
	}

	/** @return iterable<array{ 0: Locale, 1: string }> */
	public static function toStringCases(): iterable {
		yield [ new Locale('sl', 'IT', 'Latn', [ 'NEDIS', 'ROJAZ', '1901' ]), 'sl_Latn_IT_1901_NEDIS_ROJAZ' ];
		yield [ new Locale('sl', 'SI', 'Latn', [ 'ROZAJ', 'BISKE' ]), 'sl_Latn_SI_BISKE_ROZAJ' ];
		yield [ new Locale('sl', 'SI', 'Latn', [ 'BISKE', 'ROZAJ' ]), 'sl_Latn_SI_BISKE_ROZAJ' ];
	}

	#[Test, DataProvider('toStringCases')]
	public function __toString_shouldProduceExpectedResult(Locale $sut, string $expectedResult): void {
		$result = $sut->__toString();

		$this->assertSame($expectedResult, $result);
	}

}
