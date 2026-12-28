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
 * @extends RuleTestCase<NoConstructorPropertyPromotionRule>
 */
#[CoversClass(NoConstructorPropertyPromotionRule::class)]
#[Medium]
final class NoConstructorPropertyPromotionRuleTest extends RuleTestCase
{
    private const string FIXTURE = __DIR__ . '/../_fixture/constructor-property-promotion.php';
    private const string MESSAGE = 'Constructor property promotion is not allowed, declare the property and assign it in the constructor instead.';

    public function testReportsConstructorPropertyPromotion(): void
    {
        $this->analyse(
            [self::FIXTURE],
            [
                [self::MESSAGE, 16],
                [self::MESSAGE, 17],
                [self::MESSAGE, 18],
                [self::MESSAGE, 19],
                [self::MESSAGE, 20],
                [self::MESSAGE, 21],
                [self::MESSAGE, 22],
                [self::MESSAGE, 23],
                [self::MESSAGE, 31],
                [self::MESSAGE, 41],
            ],
        );
    }

    public function testReportsErrorsWithIdentifier(): void
    {
        foreach ($this->gatherAnalyserErrors([self::FIXTURE]) as $error) {
            $this->assertSame('constructorPropertyPromotion.notAllowed', $error->getIdentifier());
        }
    }

    protected function getRule(): Rule
    {
        return new NoConstructorPropertyPromotionRule;
    }
}
