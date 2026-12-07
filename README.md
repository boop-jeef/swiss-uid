# swiss-uid

Validate and format Swiss business identification numbers (UID, IDE, UID-Nummer), for example `CHE-123.456.788`. Pure PHP, no dependencies.

Published by [Art Construction](https://art-construction.ch/), a Swiss software publisher for building companies. Free online tools: [art-construction.ch/outils](https://art-construction.ch/outils/).

## Install

From GitHub:

```
composer config repositories.swiss-uid vcs https://github.com/boop-jeef/swiss-uid
composer require art-construction/swiss-uid
```

## Use

```php
use ArtConstruction\SwissUid\SwissUid;

SwissUid::normalize('che123456788 tva');   // "CHE-123.456.788"
SwissUid::isValid('CHE-123.456.788');      // true
SwissUid::isValid('CHE-123.456.789');      // false (wrong check digit)
SwissUid::checkDigit('12345678');          // 8
```

Accepted input: upper or lower case, optional `CHE` prefix, spaces, dots or hyphens as separators, optional `TVA`, `MWST`, `IVA`, `HR` or `RC` suffix.

### Laravel

```php
'uid' => ['required', 'string', function ($attribute, $value, $fail) {
    if (! SwissUid::isValid($value)) {
        $fail('Invalid Swiss UID.');
    }
}],
```

## What is not checked

Only the format and the modulo 11 check digit (weights 5, 4, 3, 2, 7, 6, 5, 4). A number that passes is not proven to exist, to be active, to be VAT registered, or to belong to the person who typed it. Use the official UID register (uid.admin.ch) for that. A suffix is accepted and then dropped.

## En français

Contrôle la forme et le chiffre de contrôle d'un numéro IDE suisse. Il ne prouve pas que l'entreprise existe : pour cela, consulter le registre IDE officiel.

## Tests

```
php tests/run.php
```

## License

MIT. See `LICENSE`.
