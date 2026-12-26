<?php

namespace Slendium\Localization;

use ArrayAccess;
use IteratorAggregate;

/**
 * Provides access to the localized variants of an item.
 *
 * The pipe operator and generator functions that operate on iterables can be combined to transform
 * localizables lazily, for example:
 *
 * ```php
 * $result = $localizable
 *   |> iterable_filter(?, fn($item) => !$item->isExpired)
 *   |> iterable_map(?, fn($item) => $item->toSomethingElse())
 *   |> LazyLocalizable::create(?);
 * ```
 *
 * Note that the above example transforms all values in the localizable.
 * Create a transformation-specific wrapper object if only the end result needs to be transformed.
 *
 * @since 1.0
 * @template T
 * @extends ArrayAccess<LocaleList|Locale,?T>
 * @extends IteratorAggregate<Locale,T>
 * @author C. Fahner
 * @copyright Slendium 2025-2026
 */
interface Localizable extends ArrayAccess, IteratorAggregate { }
