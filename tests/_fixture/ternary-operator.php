<?php declare(strict_types=1);
/*
 * This file is part of sebastian/phpstan-rules.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace SebastianBergmann\PHPStanRules\TestFixture;

function ternary(bool $condition, ?string $value, int $count): void
{
    // Reported
    $a = $condition ? 'yes' : 'no';
    $b = $condition ? 1 : ($count > 1 ? 2 : 3);
    $c = $condition ? $value : 's';
    $d = $condition ? 's' : $value;
    $e = $condition ? 's' : 's';
    $f = $condition ? '' : '';
    $g = $condition ? 'was' : 's';
    $h = $condition ? 's' : 'es';
    $i = $condition ? '' : 'were';
    $j = $condition ? 'has' : 'were';

    // Not reported: selects between the singular and the plural form of a word
    $k = $count !== 1 ? 's' : '';
    $l = $count === 1 ? '' : 's';
    $m = $count !== 1 ? 'es' : '';
    $n = $count === 1 ? '' : 'es';
    $o = $count !== 1 ? 'were' : 'was';
    $p = $count === 1 ? 'was' : 'were';
    $q = $count !== 1 ? 'have' : 'has';
    $r = $count === 1 ? 'has' : 'have';

    // Not reported: short form of the ternary operator
    $s = $value ?: 'default';
}
