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
final class PropertyHooks
{
    public string $a {
        get => 'value';
    }
    public string $b {
        get {
            return $this->b;
        }
        set(string $value) {
            $this->b = trim($value);
        }
    }

    public function __construct(
        public string $c {
            set => trim($value);
        },
    ) {
    }
}

interface PropertyHooksInInterface
{
    public string $a { get; }
}

abstract class AbstractPropertyHooks
{
    abstract public string $a {
        get;
        set;
    }
}

$object = new class
{
    public string $a {
        get => 'value';
    }
};

// Not reported
final class NoPropertyHooks
{
    public private(set) string $a = 'value';
    private string $b             = 'value';

    public function b(): string
    {
        return $this->b;
    }
}
