<?php

namespace Slendium\LocalizationTests\Base;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Slendium\Localization\Base\Locale;
use Slendium\LocalizationTests\StringableObject;

/**
 * @internal
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
#[CoversClass(Locale::class)]
final class LocaleTest extends TestCase {

	#[Test]
	public function fromMixed_shouldReturnSameInstance(): void {
		$locale = Locale::defaultLocale();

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

}
