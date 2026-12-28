<?php declare(strict_types=1);
/*
 * This file is part of sebastian/phpstan-rules.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace SebastianBergmann\PHPStanRules;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Medium;

/**
 * @extends RuleTestCase<NoPropertyHookRule>
 */
#[CoversClass(NoPropertyHookRule::class)]
#[Medium]
final class NoPropertyHookRuleTest extends RuleTestCase
{
    private const string FIXTURE = __DIR__ . '/../_fixture/property-hook.php';
    private const string MESSAGE = 'Property hook is not allowed, use a method instead.';

    public function testReportsPropertyHooks(): void
    {
        $this->analyse(
            [self::FIXTURE],
            [
                [self::MESSAGE, 16],
                [self::MESSAGE, 19],
                [self::MESSAGE, 22],
                [self::MESSAGE, 29],
                [self::MESSAGE, 37],
                [self::MESSAGE, 43],
                [self::MESSAGE, 44],
                [self::MESSAGE, 51],
            ],
        );
    }

    public function testReportsErrorsWithIdentifier(): void
    {
        foreach ($this->gatherAnalyserErrors([self::FIXTURE]) as $error) {
            $this->assertSame('propertyHook.notAllowed', $error->getIdentifier());
        }
    }

    protected function getRule(): Rule
    {
        return new NoPropertyHookRule;
    }
}
