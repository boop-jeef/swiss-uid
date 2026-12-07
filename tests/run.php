<?php

declare(strict_types=1);

require __DIR__ . '/../src/SwissUid.php';

use ArtConstruction\SwissUid\SwissUid;

$failures = 0;
$count = 0;

function same($expected, $actual, string $label): void
{
    global $failures, $count;
    $count++;
    if ($expected !== $actual) {
        $failures++;
        echo "FAIL {$label}: expected " . var_export($expected, true) . ', got ' . var_export($actual, true) . "\n";
    }
}

foreach (['CHE-123.456.788', 'che-123.456.788', 'CHE123456788', '123456788', ' CHE 123 456 788 ', 'CHE-123.456.788 TVA', 'CHE-123.456.788 MWST', 'CHE-123.456.788 IVA', 'CHE-123.456.788 HR', 'CHE-123.456.788 RC'] as $input) {
    same('CHE-123.456.788', SwissUid::normalize($input), "normalize {$input}");
    same(true, SwissUid::isValid($input), "valid {$input}");
}

// Example used by the python-stdnum documentation.
same(true, SwissUid::isValid('CHE-100.155.212'), 'reference number');
same(false, SwissUid::isValid('CHE-100.155.213'), 'reference number, wrong check digit');

same(false, SwissUid::isValid('CHE-123.456.789'), 'wrong check digit');

foreach (['', 'CHE', 'CHE-123.456.78', 'CHE-123.456.7888', 'ABC-123.456.788', 'CHE-123.456.788 XYZ', 'CHE-12A.456.788'] as $input) {
    same(null, SwissUid::normalize($input), "bad shape '{$input}'");
    same(false, SwissUid::isValid($input), "bad shape invalid '{$input}'");
}

same(8, SwissUid::checkDigit('12345678'), 'check digit');
same(null, SwissUid::checkDigit('00000003'), 'check digit 10');
for ($d = 0; $d <= 9; $d++) {
    same(false, SwissUid::isValid('00000003' . $d), "impossible number with {$d}");
}

foreach (['1234567', '123456789', "12345678\n", 'abcdefgh'] as $input) {
    $thrown = false;
    try {
        SwissUid::checkDigit($input);
    } catch (InvalidArgumentException $e) {
        $thrown = true;
    }
    same(true, $thrown, 'checkDigit rejects ' . json_encode($input));
}

echo "{$count} checks, {$failures} failure(s)\n";
exit($failures === 0 ? 0 : 1);
