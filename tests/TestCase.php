<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\traits\CertificateHelper;

/**
 * Class TestCase.
 *
 * @package Tests
 * @author annejan@noprotocol.nl
 */
abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use CertificateHelper;
}
