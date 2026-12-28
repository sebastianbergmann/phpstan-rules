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
 * @extends RuleTestCase<NoTernaryOperatorRule>
 */
#[CoversClass(NoTernaryOperatorRule::class)]
#[Medium]
final class NoTernaryOperatorRuleTest extends RuleTestCase
{
    private const string FIXTURE = __DIR__ . '/../_fixture/ternary-operator.php';
    private const string MESSAGE = 'Ternary operator is not allowed, use an if statement instead.';

    public function testReportsTernaryOperatorUnlessItSelectsBetweenSingularAndPlural(): void
    {
        $this->analyse(
            [self::FIXTURE],
            [
                [self::MESSAGE, 15],
                [self::MESSAGE, 16],
                [self::MESSAGE, 16],
                [self::MESSAGE, 17],
                [self::MESSAGE, 18],
                [self::MESSAGE, 19],
                [self::MESSAGE, 20],
                [self::MESSAGE, 21],
                [self::MESSAGE, 22],
                [self::MESSAGE, 23],
                [self::MESSAGE, 24],
            ],
        );
    }

    public function testReportsErrorsWithIdentifier(): void
    {
        foreach ($this->gatherAnalyserErrors([self::FIXTURE]) as $error) {
            $this->assertSame('ternary.notAllowed', $error->getIdentifier());
        }
    }

    protected function getRule(): Rule
    {
        return new NoTernaryOperatorRule;
    }
}
