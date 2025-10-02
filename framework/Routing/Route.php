<?php

namespace Somecode\Framework\Routing;

class Route
{
    public static function get(string $uri, callable|array $handle): array
    {
        return ['GET', $uri, $handle];
    }

    public static function post(string $uri, callable|array $handle): array
    {
        return ['POST', $uri, $handle];
    }
}