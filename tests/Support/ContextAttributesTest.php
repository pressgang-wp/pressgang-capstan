<?php

namespace PressGang\Capstan\Tests\Support;

use PHPUnit\Framework\TestCase;
use PressGang\Attributes\Context;
use PressGang\Capstan\Support\ContextAttributes;

// The attribute class is deliberately not defined here: discovery must work
// by name alone, without the framework loaded.
class AttributedFixture
{
    #[Context]
    protected function get_outputs(): array
    {
        return [];
    }

    #[Context('featured')]
    protected function get_hero_featured(): string
    {
        return '';
    }

    #[Context(key: 'named')]
    protected function get_named_argument(): string
    {
        return '';
    }

    #[Context]
    public function summary(): string
    {
        return '';
    }

    protected function get_helper(): string
    {
        return '';
    }
}

class AttributedChildFixture extends AttributedFixture
{
    protected function get_outputs(): array
    {
        return [];
    }
}

class ContextAttributesTest extends TestCase
{
    public function testMapsAttributedGettersToContextKeys(): void
    {
        $this->assertSame(
            [
                'outputs' => 'get_outputs',
                'featured' => 'get_hero_featured',
                'named' => 'get_named_argument',
                'summary' => 'summary',
            ],
            ContextAttributes::map(new \ReflectionClass(AttributedFixture::class))
        );
    }

    public function testOverridesInheritTheParentAttribute(): void
    {
        $map = ContextAttributes::map(new \ReflectionClass(AttributedChildFixture::class));

        $this->assertSame('get_outputs', $map['outputs']);
        $this->assertSame('get_hero_featured', $map['featured']);
    }

    public function testUnmarkedGettersAreNotMapped(): void
    {
        $this->assertNotContains(
            'get_helper',
            ContextAttributes::map(new \ReflectionClass(AttributedFixture::class))
        );
    }
}
