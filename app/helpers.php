<?php

if (! function_exists('tenant_route')) {
    /**
     * Generate a URL for a named tenant route on the current domain.
     */
    function tenant_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        return route($name, $parameters, $absolute);
    }
}
