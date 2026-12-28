<?php

namespace Slendium\Localization;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use LogicException;
use OutOfBoundsException;
use Override;
use Traversable;

/**
 * An ordered priority list of locales.
 *
 * @since 1.0
 * @implements ArrayAccess<int<0,max>, Locale>
 * @implements IteratorAggregate<int<0,max>, Locale>
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final readonly class LocaleList implements ArrayAccess, Countable, IteratorAggregate {

	/** @since 1.0 */
	public static function fromHttpAcceptLanguage(string $acceptLanguage): self {
		$weighted = [ ];
		foreach (\explode(',', \trim($acceptLanguage)) as $locale) {
			if (($weightedLocale = self::parseWeightedLocale($locale)) !== null) {
				$weighted[] = $weightedLocale;
			}
		}

		\usort($weighted, static fn($a, $b) => $b->q <=> $a->q);
		return new self(\array_map(static fn($w) => $w->locale, $weighted));
	}

	/**
	 * @since 1.0
	 * @param iterable<Locale> $iterable
	 */
	public static function fromIterable(iterable $iterable): self {
		return new self(\iterator_to_array($iterable, preserve_keys: false));
	}

	/** @since 1.0 */
	public function __construct(

		/**
		 * @since 1.0
		 * @var list<Locale>
		 */
		public array $locales,

	) { }

	#[Override]
	public function offsetExists(mixed $offset): bool {
		return isset($this->locales[$offset]);
	}

	#[Override]
	public function offsetGet(mixed $offset): Locale {
		return $this->locales[$offset]
			?? throw new OutOfBoundsException("Offset `$offset` is out of bounds for locale list");
	}

	#[Override]
	public function offsetSet(mixed $offset, mixed $value): void {
		throw new LogicException('Unexpected attempt to modify locale list');
	}

	#[Override]
	public function offsetUnset(mixed $offset): void {
		throw new LogicException('Unexpected attempt to modify locale list');
	}

	#[Override]
	public function count(): int {
		return \count($this->locales);
	}

	#[Override]
	public function getIterator(): Traversable {
		return new ArrayIterator($this->locales); // @phpstan-ignore return.type (ArrayIterator seems to forget about int key range)
	}

	/** @return ?object{locale:Locale,q:float} */
	private static function parseWeightedLocale(string $localeString): ?object {
		$locale = null;
		$q = null;
		foreach (\explode(';', \trim($localeString)) as $part) {
			if (\strpos($part, '=') !== false) {
				$q = self::parseQualityValue($part);
			} else {
				$locale = Locale::parse(\trim($part));
			}
		}
		return $locale !== null
			? (object)[ 'locale' => $locale, 'q' => $q ?? 1.0 ]
			: null;
	}

	private static function parseQualityValue(string $qv): ?float {
		$qv = \array_map(\trim(...), \explode('=', \strtolower($qv)));
		return \count($qv) === 2 && $qv[0] === 'q' && \is_numeric($qv[1])
			? (float)$qv[1]
			: null;
	}

}
