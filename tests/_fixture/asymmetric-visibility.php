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
final class AsymmetricVisibility
{
    public private(set) static string $a = 'value';
    public private(set) string $b        = 'value';
    public protected(set) string $c      = 'value';
    protected private(set) string $d     = 'value';
    private(set) string $e               = 'value';
    public public(set) string $f         = 'value';
    public protected(set) readonly string $g;

    public function __construct(
        public private(set) string $h,
        private(set) string $i,
        public public(set) readonly string $j,
        string $k,
    ) {
        $this->g = $k;
    }
}

abstract class AbstractAsymmetricVisibility
{
    abstract public protected(set) string $a {
        get;
        set;
    }
}

$object = new class
{
    public private(set) string $a = 'value';
};

// Not reported
final class NoAsymmetricVisibility
{
    public static string $a = 'value';
    public string $b        = 'value';
    protected string $c     = 'value';
    private string $d       = 'value';
    public readonly string $e;
    public string $f {
        set => trim($value);
    }

    public function __construct(
        public string $g,
        private readonly string $h,
        string $i,
    ) {
        $this->e = $i;
    }
}

final readonly class NoAsymmetricVisibilityInReadonlyClass
{
    public function __construct(public string $a)
    {
    }
}
