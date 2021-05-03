<?php

namespace Tests\Unit\Functions;

use Tests\TestCase;

class CypressTest extends TestCase
{
    public function testCypressAttr()
    {
        $old = $_SERVER['APP_ENV'];

        $_SERVER['APP_ENV'] = 'prod';
        $this->assertEquals("", cypress("foo"));

        $_SERVER['APP_ENV'] = 'not-prod';
        $this->assertEquals(" data-cy=foo ", cypress("foo"));

        $_SERVER['APP_ENV'] = $old;
    }
}
