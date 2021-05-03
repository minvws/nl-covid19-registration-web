<?php

use Illuminate\Support\Env;

/**
 * This blade function will add a cypress data-attribute on non-prod environments. This allows us to test with cypress,
 * without cluttering the production environment with useless data-attributes.
 *
 * @param string $attr
 * @return string
 */
function cypress(string $attr): string
{
    if (strtolower(Env::get('APP_ENV')) == "prod") {
        return "";
    }

    return " data-cy=$attr ";
}
