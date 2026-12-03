<?php

namespace PressGang\Capstan\Support;

/**
 * Reads the getters a controller publishes with #[Context].
 *
 * Mirrors AbstractController's discovery by reflection alone: the attribute
 * is matched by name and its arguments read without instantiating it, so
 * this works against framework versions that predate the attribute (they
 * simply report none).
 */
final class ContextAttributes
{
    public const ATTRIBUTE = 'PressGang\\Attributes\\Context';

    /**
     * Context key => method name for every #[Context] getter on the class.
     *
     * @return array<string, string>
     */
    public static function map(\ReflectionClass $class): array
    {
        $map = [];

        foreach ($class->getMethods() as $method) {
            $attribute = self::find($method);

            if ($attribute === null) {
                continue;
            }

            $arguments = $attribute->getArguments();
            $name = $method->getName();
            $key = $arguments[0] ?? $arguments['key'] ?? (str_starts_with($name, 'get_') ? substr($name, 4) : $name);

            $map[(string) $key] = $name;
        }

        return $map;
    }

    /**
     * The attribute on a method, or on the parent method it overrides —
     * the framework inherits #[Context] through overrides.
     */
    private static function find(\ReflectionMethod $method): ?\ReflectionAttribute
    {
        while (true) {
            $attributes = $method->getAttributes(self::ATTRIBUTE);

            if ($attributes !== []) {
                return $attributes[0];
            }

            $parent = $method->getDeclaringClass()->getParentClass();

            if ($parent === false || ! $parent->hasMethod($method->getName())) {
                return null;
            }

            $method = $parent->getMethod($method->getName());
        }
    }
}
