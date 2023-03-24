<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Signup;

use App\Services\Signup\Kvk\KvkClient;
use App\Services\Signup\Kvk\KvkService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class KvkServiceTest extends TestCase
{
    /**
     * @var array
     */
    protected $container;
    /**
     * @var MockHandler
     */
    protected $mock;

    public function testKvkService()
    {
        $this->markTestSkipped("Need KVK test key");

        $service = $this->createService();

        $this->mock->append(
            new Response(404, [], ''),
            new Response(204, [], ''),
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__kvk_response-001.json")),
        );

        // 400 responses
        $response = $service->getProfile('12345678');
        $this->assertNull($response);

        // 204 response
        $response = $service->getProfile('12345678');
        $this->assertNull($response);

        // 200 response
        $response = $service->getProfile('12345678');
        $this->assertIsArray($response);
        $this->assertEquals($response['resultaten'][0]['handelsnaam'], "Test EMZ Dagobert");

        // Check if the request we send matches what we expect to send
        /** @var Request $req */
        $req = $this->container[2]['request'];
        $this->assertEquals($req->getMethod(), "GET");
        $this->assertEquals($req->getUri()->getPath(), "");
        $this->assertEquals($req->getUri()->getQuery(), "kvkNumber=12345678");
    }

    public function testMainbranch()
    {
        $this->markTestSkipped("Need KVK test key");

        $service = $this->createService();

        $this->mock->append(
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__kvk_response-001.json")),
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__kvk_response-002.json")),
            new Response(204, [], ''),
        );

        $response = $service->queryMainBranch("11112222");
        $this->assertIsArray($response);
        $this->assertEquals($response['handelsnaam'], "Test EMZ Dagobert");

        // No main branch, just pick the first entry
        $response = $service->queryMainBranch("11112222");
        $this->assertIsArray($response);
        $this->assertEquals($response['handelsnaam'], "Test BV Donald");

        $response = $service->queryMainBranch("11112222");
        $this->assertNull($response);
    }

    protected function createService()
    {
        $this->container = [];
        $this->mock = new MockHandler([]);

        $handlerStack = HandlerStack::create($this->mock);
        $handlerStack->push(Middleware::history($this->container));
        $client = new Client(['handler' => $handlerStack]);

        return new KvkService(new KvkClient($client));
    }
}
