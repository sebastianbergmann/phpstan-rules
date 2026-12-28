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
 * @extends RuleTestCase<NoNullCoalescingAssignmentOperatorRule>
 */
#[CoversClass(NoNullCoalescingAssignmentOperatorRule::class)]
#[Medium]
final class NoNullCoalescingAssignmentOperatorRuleTest extends RuleTestCase
{
    private const string FIXTURE = __DIR__ . '/../_fixture/null-coalescing-assignment-operator.php';
    private const string MESSAGE = 'Null coalescing assignment operator is not allowed, use an if statement instead.';

    public function testReportsNullCoalescingAssignmentOperator(): void
    {
        $this->analyse(
            [self::FIXTURE],
            [
                [self::MESSAGE, 18],
                [self::MESSAGE, 19],
            ],
        );
    }

    public function testReportsErrorsWithIdentifier(): void
    {
        foreach ($this->gatherAnalyserErrors([self::FIXTURE]) as $error) {
            $this->assertSame('nullCoalescingAssignment.notAllowed', $error->getIdentifier());
        }
    }

    protected function getRule(): Rule
    {
        return new NoNullCoalescingAssignmentOperatorRule;
    }
}
