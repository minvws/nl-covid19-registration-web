<?php

namespace App\Services;

/**
 * Class HorseBatteryService. A password generator inspired by https://xkcd.com/936/
 *
 * Author jthijssen@noxlogic.nl
 */
class HorseBatteryService
{
    /** @var array<string> */
    protected $wordlist;

    /**
     * HorseBatteryService constructor.
     *
     * @param string $wordlistPath
     */
    public function __construct(string $wordlistPath)
    {
        $wordlist = file($wordlistPath, FILE_IGNORE_NEW_LINES);
        if ($wordlist === false) {
            throw new \RuntimeException('Wordlist not found!');
        }

        $this->wordlist = $wordlist;
    }

    /**
     * @param int $wordCount
     * @return string
     * @throws \Exception
     */
    public function generate(int $wordCount = 4)
    {
        $length = count($this->wordlist);

        $pw = '';
        for ($i = 1; $i <= $wordCount; $i++) {
            $plain = false;
            while (!$plain) {
                $key = random_int(0, $length - 1); /** @phpstan-ignore-line */
                if ((preg_match("/^[a-zA-Z0-9\-]+$/", $this->wordlist[$key]) == 1)) {
                    $plain = true;
                    $pw = $pw . ucwords($this->wordlist[$key]);
                }
            }
        }

        return $pw;
    }
}
