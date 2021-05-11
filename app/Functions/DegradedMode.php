<?php

use Illuminate\Support\Env;

/**
 * This blade function will return true when the "degraded" file exists.
 */
function inDegradedMode(): bool
{
    clearstatcache();

    return file_exists(App::storagePath() . '/framework/degraded');
}
