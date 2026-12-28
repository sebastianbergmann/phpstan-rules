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

/**
 * @param array<string, string> $array
 */
function nullCoalescingAssignment(?string $value, array $array): void
{
    // Reported
    $value ??= 'default';
    $array['key'] ??= 'default';

    // Not reported
    $a = $value ?? 'default';
    $a .= 'suffix';

    if (!isset($array['another-key'])) {
        $array['another-key'] = 'default';
    }
}
