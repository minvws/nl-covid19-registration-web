<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Translation\FileLoader;

/*
 * This service provider overrides the translation.loader singleton to load FIRST the default paths and afterwards
 * update with the custom language paths for the different application modes. This is not the default behaviour of
 * the laravel translation loader.
 */
class TranslationServiceProvider extends \Illuminate\Translation\TranslationServiceProvider
{
    protected function registerLoader()
    {
        $this->app->singleton('translation.loader', function ($app) {
            return new class ($app['files'], $app['path.lang']) extends FileLoader {
                protected function loadJsonPaths($locale)
                {
                    // First load default path, THEN the json files
                    return collect(array_merge([$this->path], $this->jsonPaths))
                        ->reduce(function ($output, $path) use ($locale) {
                            if ($this->files->exists($full = "{$path}/{$locale}.json")) {
                                $decoded = json_decode($this->files->get($full), true);

                                if (is_null($decoded) || json_last_error() !== JSON_ERROR_NONE) {
                                    throw new \RuntimeException(
                                        "Translation file [{$full}] contains an invalid JSON structure."
                                    );
                                }

                                $output = array_merge($output, $decoded);
                            }

                            return $output;
                        }, []);
                }
            };
        });
    }
}
