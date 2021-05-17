<?php

namespace App\Http\Csp\Policies;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policies\Policy;
use Spatie\Csp\Scheme;

class Basic extends Policy
{
    /**
     * @return void
     * @throws \Spatie\Csp\Exceptions\InvalidDirective
     * @throws \Spatie\Csp\Exceptions\InvalidValueSet
     */
    public function configure()
    {
        $this->addDirective(Directive::DEFAULT, Keyword::SELF)
            ->addDirective(Directive::SCRIPT, Keyword::STRICT_DYNAMIC)
            ->addDirective(Directive::STYLE, Keyword::SELF)
            ->addDirective(Directive::CONNECT, [Keyword::SELF, 'data:'])
            ->addDirective(Directive::BLOCK_ALL_MIXED_CONTENT, false)
            ->addDirective(Directive::FORM_ACTION, Keyword::SELF)
            ->addDirective(Directive::IMG, Scheme::DATA)
            ->addDirective(Directive::IMG, Keyword::SELF)
            ->addDirective(Directive::OBJECT, Keyword::NONE)
            ->addNonceForDirective(Directive::SCRIPT)
            ->addNonceForDirective(Directive::STYLE)
        ;
    }
}
