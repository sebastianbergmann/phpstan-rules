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

// Reported
final class ConstructorPropertyPromotion
{
    public function __construct(
        public string $a,
        protected string $b,
        private string $c,
        readonly string $d,
        private readonly string $e,
        public private(set) string $f,
        final public string $g,
        private string $h = 'default',
    ) {
    }
}

final class ConstructorPropertyPromotionWithPropertyHook
{
    public function __construct(
        public string $a {
            set => trim($value);
        },
        string $b,
    ) {
    }
}

$object = new class('value')
{
    public function __construct(private string $a)
    {
    }
};

// Not reported
final class NoConstructorPropertyPromotion
{
    private readonly string $a;

    public function __construct(string $a, string $b = 'default')
    {
        $this->a = $a;
    }

    public function method(string $a): void
    {
    }
}
