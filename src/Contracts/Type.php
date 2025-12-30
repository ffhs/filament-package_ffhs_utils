<?php

namespace Ffhs\FfhsUtils\Contracts;

interface Type
{
    public static function identifier(): string;

    public static function make(): static;

    public static function getTypeFromIdentifier(string $identifier): ?static;

    /**
     * @return array<static>
     */
    public static function getAllTypes(): array;

    public static function displayname(): string;
}
