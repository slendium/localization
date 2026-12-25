# Localization abstractions

![No AI](https://custom-icon-badges.demolab.com/badge/No%20AI-2f2f2f?logo=non-ai&logoColor=white&logoSize=auto)
![PHP Version](https://img.shields.io/badge/PHP-%E2%89%A58.6-4f5b93)
![Packagist Version](https://img.shields.io/packagist/v/slendium/localization)
![Packagist License](https://img.shields.io/packagist/l/slendium/localization)
![Packagist Downloads](https://img.shields.io/packagist/dt/slendium/localization)

Provides framework-agnostic localization abstractions in PHP.
Features:

* PHPDocs with type hints for static analyzers
* Works with PHP-native standards ([RFC 4646, CLDR](https://www.php.net/manual/en/class.locale.php))
* Default implementations, including `DateTime` and money types

## Installation

Run `composer require slendium/localization` to add it to your project.

## Example

Create a domain-specific object with a translatable `$name` property.

```php
class Product {
  /** @var Localizable<non-empty-string> */
  public Localizable $name;
}
```

Now consume this object in an `EmailGenerator` template.

```php
class OrderEmailGenerator extends EmailGenerator {

  public function __construct(
    /** @var list<Product> */
    private array $products
  ) { }

  #[Override]
  public function generateBody(): iterable {
    yield $this->getSalutation($this->getCustomerName()); // combines localizable information with a customer name
    yield '<br><br>';
    yield $this->translate('thanks_for_ordering'); // a Localizable from a static dictionary
    yield from [ '<table><tr><th>', $this->translate('product_category'), '</th></tr>' ];
    foreach ($this->products as $product) {
      yield from [ '<tr><td>', $product->name, '</td></tr>' ]; // $product->name is a localizable
    }
    yield '</table>';
    yield $this->getSignature(); // another localizable
  }
}
```

The email generator can simply return a mix of markup and localizables to be converted to their
translated equivalents at a later stage.

## Motivation

To provide abstractions that cover the various ways ways of doing localization in PHP (array dictionaries,
[gettext](https://www.php.net/manual/en/book.gettext.php), framework-specific implementations, per-object
dictionaries in database entities, etc.).
Code that is responsible for composing a locale-specific output (HTML, JSON, PDF, e-mail, etc.) should
not need to know about these underlying mechanisms.
