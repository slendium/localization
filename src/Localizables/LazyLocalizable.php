<?php

namespace Slendium\Localization\Localizables;

use Iterator;
use LogicException;
use NoDiscard;
use Override;
use Traversable;

use Slendium\Localization\Common\LocaleMap;
use Slendium\Localization\Locale;
use Slendium\Localization\LocaleList;
use Slendium\Localization\Localizable;

/**
 * An immutable localizable object whose input is not iterated until a value is accessed from it.
 *
 * @since 1.0
 * @template TValue
 * @implements Localizable<TValue>
 * @author C. Fahner
 * @copyright Slendium 2026
 */
final class LazyLocalizable implements Localizable {

	/**
	 * A static construction method.
	 *
	 * This method returns the interface instead of the concrete type, making it more convenient to
	 * use with static analyzers.
	 *
	 * For use with first class callable syntax, ie. `LazyLocalizable::create(...)`.
	 *
	 * @since 1.0
	 * @template T
	 * @param iterable<Locale,T> $values
	 * @return Localizable<T>
	 */
	#[NoDiscard]
	public static function create(iterable $values): Localizable {
		return new self($values);
	}

	/** @var LocaleMap<TValue> */
	private LocaleMap $map {
		get => $this->map ??= $this->init_map();
	}

	/** @var ?iterable<Locale, TValue> */
	private ?iterable $values;

	/**
	 * @since 1.0
	 * @param iterable<Locale, TValue> $values
	 */
	public function __construct(iterable $values) {
		$this->values = $values;
	}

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
		throw new LogicException('Unexpected attempt to modify a lazy localizable');
	}

	#[Override]
	public function offsetUnset(mixed $offset): void {
		throw new LogicException('Unexpected attempt to modify a lazy localizable');
	}

	#[Override]
	public function getIterator(): Traversable {
		yield from $this->map;
	}

	/** @return LocaleMap<TValue> */
	private function init_map(): LocaleMap {
		// @phpstan-ignore argument.type (this->values is never NULL here)
		$map = new LocaleMap($this->values);
		$this->values = null;
		return $map;
	}

}
