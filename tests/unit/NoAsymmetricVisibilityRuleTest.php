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
 * @extends RuleTestCase<NoAsymmetricVisibilityRule>
 */
#[CoversClass(NoAsymmetricVisibilityRule::class)]
#[Medium]
final class NoAsymmetricVisibilityRuleTest extends RuleTestCase
{
    private const string FIXTURE = __DIR__ . '/../_fixture/asymmetric-visibility.php';
    private const string MESSAGE = 'Asymmetric visibility is not allowed, use a single visibility modifier instead.';

    public function testReportsAsymmetricVisibility(): void
    {
        $this->analyse(
            [self::FIXTURE],
            [
                [self::MESSAGE, 15],
                [self::MESSAGE, 16],
                [self::MESSAGE, 17],
                [self::MESSAGE, 18],
                [self::MESSAGE, 19],
                [self::MESSAGE, 20],
                [self::MESSAGE, 21],
                [self::MESSAGE, 24],
                [self::MESSAGE, 25],
                [self::MESSAGE, 26],
                [self::MESSAGE, 35],
                [self::MESSAGE, 43],
            ],
        );
    }

    public function testReportsErrorsWithIdentifier(): void
    {
        foreach ($this->gatherAnalyserErrors([self::FIXTURE]) as $error) {
            $this->assertSame('asymmetricVisibility.notAllowed', $error->getIdentifier());
        }
    }

    protected function getRule(): Rule
    {
        return new NoAsymmetricVisibilityRule;
    }
}
