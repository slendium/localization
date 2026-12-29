<?php

namespace Slendium\Localization\Localizables;

use LogicException;
use Override;
use Traversable;

use Slendium\Localization\Common\LocaleMap;
use Slendium\Localization\Locale;
use Slendium\Localization\LocaleList;
use Slendium\Localization\Localizable;

/**
 * @since 1.0
 * @template TValue
 * @implements Localizable<TValue>
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
final class ImmutableLocalizable implements Localizable {

	/**
	 * Converts the given iterable to a localizable, skipping keys that can't be parsed as a locale.
	 *
	 * @since 1.0
	 * @template T
	 * @param iterable<non-empty-string, T> $map
	 * @return self<T>
	 */
	public static function fromStringMap(iterable $map): self {
		return self::fromLocaleMap(self::generateLocaleMappedValues($map));
	}

	/**
	 * @since 1.0
	 * @template T
	 * @param iterable<Locale, T> $map
	 * @return self<T>
	 */
	public static function fromLocaleMap(iterable $map): self {
		return new self(new LocaleMap($map));
	}

	private function __construct(

		/** @var LocaleMap<TValue> */
		private readonly LocaleMap $map,

	) { }

	#[Override]
	public function offsetExists(mixed $offset): bool {
		if ($offset instanceof Locale) {
			return isset($this->map[$offset]);
		}

		foreach ($offset as $locale) {
			if (isset($this->map[$locale])) {
				return true;
			}
		}
		return false;
	}

	#[Override]
	public function offsetGet(mixed $offset): mixed {
		if ($offset instanceof Locale) {
			return isset($this->map[$offset])
				? $this->map[$offset]
				: null;
		}

		foreach ($offset as $locale) {
			if (isset($this->map[$locale])) {
				return $this->map[$locale];
			}
		}
		return null;
	}

	#[Override]
	public function offsetSet(mixed $offset, mixed $value): void {
		throw new LogicException('Unexpected attempt to modify an immutable localizable');
	}

	#[Override]
	public function offsetUnset(mixed $offset): void {
		throw new LogicException('Unexpected attempt to modify an immutable localizable');
	}

	#[Override]
	public function getIterator(): Traversable {
		yield from $this->map;
	}

	/**
	 * @template T
	 * @param iterable<non-empty-string, T> $iterable
	 * @return iterable<Locale, T>
	 */
	private static function generateLocaleMappedValues(iterable $iterable): iterable {
		foreach ($iterable as $locale => $value) {
			$locale = Locale::parse($locale);

			if ($locale !== null) {
				yield $locale => $value;
			}
		}
	}

}
