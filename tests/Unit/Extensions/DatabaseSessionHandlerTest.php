<?php

declare(strict_types=1);

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

namespace Tests\Unit\Extensions;

use App\Extensions\DatabaseSessionHandler;
use Illuminate\Container\Container;
use Illuminate\Database\Connection;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

/**
 *
 */
class MockedDatabaseSessionHandler extends DatabaseSessionHandler
{
    public function publicAddRequestInformation(&$payload)
    {
        $this->addRequestInformation($payload);
        return $this;
    }
}

class DatabaseSessionHandlerTest extends TestCase
{
    public function testPayload()
    {
        $mockConnection = Mockery::mock(Connection::class);

        $container = new Container();
        $container->bind('request', function () {
            $req = new Request();
            $req->server->set('REMOTE_ADDR', '1.1.1.1');
            $req->headers->set('User-Agent', 'mock-agent/1.0');
            return $req;
        });

        $handler = new MockedDatabaseSessionHandler($mockConnection, "table", 5, $container);

        $payload = [];
        $handler->publicAddRequestInformation($payload);

        $this->assertEquals($payload, ['ip_address' => '1.1.1.1']);
    }
}
