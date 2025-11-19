<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Class LanguageController
 *
 * @package App\Http\Controllers
 * @author jthijssen@noxlogic.nl
 */
class LanguageController extends BaseController
{
    /**
     * @param string $locale
     * @return \Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse
     */
    public function changeLanguage(Request $request, string $locale)
    {
        if (in_array($locale, \Config::get('app.locales'))) {
            session(['locale' => $locale]);
        }

        $referer = $request->server->get('HTTP_REFERER');
        if (!empty($referer) && !$this->isValidReferer($referer)) {
            // Not a valid referer, redirect back to the main index page
            return redirect('/');
        }

        return redirect()->back();
    }

    /**
     * @param string $referer
     * @return bool
     */
    protected function isValidReferer(string $referer): bool
    {
        $host = parse_url($referer, PHP_URL_HOST);
        if (!empty($host)) {
            /** @var string $whitelistDomains */
            $whitelistDomains = env('WHITELIST_DOMAINS', '');
            $domains = explode(",", $whitelistDomains);
            foreach ($domains as $domain) {
                $domain = trim($domain);

                if (!empty($domain) && $domain === $host) {
                    return true;
                }
            }
        }

        return false;
    }
}
