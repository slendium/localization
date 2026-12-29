<?php

namespace Slendium\Localization;

use Locale as SplLocale;
use NoDiscard;
use Stringable;

/**
 * A semantic wrapper around RFC 4646 locale strings.
 *
 * The `__toString()`  method is equivalent to calling `\Locale::canonicalize()`, except the variants
 * will be sorted alphabetically.
 *
 * @see https://www.php.net/manual/en/class.locale.php			PHP reference for Locale.
 * @see https://www.php.net/manual/en/locale.canonicalize.php	PHP reference for Locale::canonicalize().
 * @since 1.0
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class Locale {

	/**
	 * The variants of the locale, if any.
	 * @since 1.0
	 * @see https://www.php.net/manual/en/locale.getallvariants.php
	 * @var list<non-empty-string>
	 */
	public array $variants;

	/** @since 1.0 */
	#[NoDiscard]
	public static function parse(string $locale): ?self {
		$subtags = SplLocale::parseLocale($locale);
		if ($subtags === null || !isset($subtags['language'])) {
			return null;
		}

		$variants = [ ];
		for ($i = 0; ; $i += 1) {
			if (!isset($subtags["variant$i"])) {
				break;
			}
			$variants[] = $subtags["variant$i"];
		}

		return new self(
			language: $subtags['language'], // @phpstan-ignore argument.type
			region: ($subtags['region'] ?? '') !== '' ? $subtags['region'] : null, // @phpstan-ignore argument.type
			script: ($subtags['script'] ?? '') !== '' ? $subtags['script'] : null, // @phpstan-ignore argument.type
			variants: $variants, // @phpstan-ignore argument.type
		);
	}

	/**
	 * Creates a locale from a mixed source.
	 *
	 * If the value is already a `Locale` instance, that instance is returned.
	 * If the value is `Stringable|string`, the resulting string is parsed.
	 * In all other cases `null` is returned.
	 *
	 * @since 1.0
	 * @return ($locale is self ? self : ?self)
	 */
	public static function fromMixed(mixed $locale): ?self {
		return match(true) {
			$locale instanceof self => $locale,
			\is_string($locale) => self::parse($locale),
			$locale instanceof Stringable => self::parse($locale->__toString()),
			default => null
		};
	}

	/** @since 1.0 */
	#[NoDiscard]
	public static function default(): self {
		return self::parse(SplLocale::getDefault())
			?? new self('en');
	}

	/**
	 * @since 1.0
	 * @param list<non-empty-string> $variants
	 */
	public function __construct(

		/**
		 * The primary language of the locale.
		 * @since 1.0
		 * @see https://www.php.net/manual/en/locale.getprimarylanguage.php
		 * @var non-empty-string
		 */
		public string $language,

		/**
		 * The region of the locale, if available.
		 * @since 1.0
		 * @see https://www.php.net/manual/en/locale.getregion.php
		 * @var ?non-empty-string
		 */
		public ?string $region = null,

		/**
		 * The script of the locale, if available.
		 * @since 1.0
		 * @see https://www.php.net/manual/en/locale.getscript.php
		 * @var ?non-empty-string
		 */
		public ?string $script = null,

		array $variants = [ ],

	) {
		\sort($variants, \SORT_STRING);
		$this->variants = $variants;
	}

	public function __toString(): string {
		$subtags = [ 'language' => $this->language ];

		if ($this->script !== null) {
			$subtags['script'] = $this->script;
		}

		if ($this->region !== null) {
			$subtags['region'] = $this->region;
		}

		foreach ($this->variants as $i => $variant) {
			$subtags["variant$i"] = $variant;
		}

		return $subtags // @phpstan-ignore return.type (let it crash)
			|> SplLocale::composeLocale(?)
			|> SplLocale::canonicalize(?); // @phpstan-ignore argument.type (let it crash)
	}

}
