<?php

use Illuminate\Support\Env;

function cypress(string $attr): string
{
    if (Env::get('APP_ENV') == "prod") {
        return "";
    }

    return " data-cy=$attr ";
}
