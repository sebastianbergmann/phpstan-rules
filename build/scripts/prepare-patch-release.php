#!/usr/bin/env php
<?php declare(strict_types=1);
/*
 * This file is part of sebastian/phpstan-rules.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
$rootDirectory = dirname(__DIR__, 2);
$changeLogFile = $rootDirectory . '/ChangeLog.md';
$branch        = 'main';

if (!is_file($changeLogFile) || !is_readable($changeLogFile) || !is_writable($changeLogFile)) {
    print $changeLogFile . ' cannot be read or written' . PHP_EOL;

    exit(1);
}

$changeLogContents = file_get_contents($changeLogFile);

// The version number is not part of the source code, the topmost version
// in the ChangeLog that has a release date is therefore the current version
if (preg_match('/^## \[(\d+)\.(\d+)\.(\d+)\] - \d{4}-\d{2}-\d{2}$/m', $changeLogContents, $matches) !== 1) {
    print 'Unable to determine the current version number from ' . $changeLogFile . PHP_EOL;

    exit(1);
}

$major      = (int) $matches[1];
$minor      = (int) $matches[2];
$patch      = (int) $matches[3];
$newVersion = $major . '.' . $minor . '.' . ($patch + 1);
$today      = date('Y-m-d');

$headingPattern = '/^## \[' . preg_quote($newVersion, '/') . '\] - .*$/m';

if (preg_match($headingPattern, $changeLogContents) !== 1) {
    print 'Unable to find the heading for version ' . $newVersion . ' in ' . $changeLogFile . PHP_EOL;

    exit(1);
}

$changeLogContents = preg_replace(
    $headingPattern,
    '## [' . $newVersion . '] - ' . $today,
    $changeLogContents,
);

$diffPattern = '/^(\[' . preg_quote($newVersion, '/') . '\]: .*\.\.\.)' . preg_quote($branch, '/') . '$/m';

if (preg_match($diffPattern, $changeLogContents) !== 1) {
    print 'Unable to find the comparison URL for version ' . $newVersion . ' in ' . $changeLogFile . PHP_EOL;

    exit(1);
}

$changeLogContents = preg_replace(
    $diffPattern,
    '${1}' . $newVersion,
    $changeLogContents,
);

file_put_contents($changeLogFile, $changeLogContents);

print 'Set release date of version ' . $newVersion . ' to ' . $today . ' in ' . $changeLogFile . PHP_EOL;
print 'Updated comparison URL of version ' . $newVersion . ' from branch ' . $branch . ' to ' . $newVersion . ' in ' . $changeLogFile . PHP_EOL;
