<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Signup;

use App\Services\Signup\Bag\BagClient;
use App\Services\Signup\Bag\BagService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use Tests\TestCase;

class BagServiceTest extends TestCase
{
    /**
     * @var array
     */
    protected $container;
    /**
     * @var MockHandler
     */
    protected $mock;

    public function testBagService()
    {
        $service = $this->createService();

        $this->mock->append(
            new Response(404, [], ''),
            new Response(204, [], ''),
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__bag_response-001.json")),
        );

        // 400 responses
        $response = $service->query('1111aa 123');
        $this->assertNull($response);

        // 204 response
        $response = $service->query('1111aa 123');
        $this->assertNull($response);

        // 200 response
        $response = $service->query('1111aa 123');
        $this->assertIsArray($response);
        $this->assertEquals(
            $response['_embedded']['zoekresultaten'][0]['omschrijving'],
            "Eenstraat 123, 1111AA Amsterdam"
        );

        // Check if the request we send matches what we expect to send
        /** @var Request $req */
        $req = $this->container[2]['request'];
        $this->assertEquals($req->getMethod(), "GET");
        $this->assertEquals($req->getUri()->getPath(), "adressen/zoek");
        $this->assertEquals($req->getUri()->getQuery(), "zoek=1111aa%20123");
    }

    public function testFindFirst()
    {
        $service = $this->createService();

        $this->mock->append(
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__bag_response-001.json")),
            new Response(200, [], file_get_contents(base_path() . "/tests/fixtures/__bag_response-002.json")),
            new Response(204, [], ''),
        );

        $response = $service->queryFirst("1111aa 123");
        $this->assertIsArray($response);
        $this->assertEquals($response['omschrijving'], "Eenstraat 123, 1111AA Amsterdam");

        $response = $service->queryFirst("1111aa 123");
        $this->assertNull($response);

        $response = $service->queryFirst("1111aa 123");
        $this->assertNull($response);
    }

    protected function createService()
    {
        $this->container = [];
        $this->mock = new MockHandler([]);

        $handlerStack = HandlerStack::create($this->mock);
        $handlerStack->push(Middleware::history($this->container));
        $client = new Client(['handler' => $handlerStack]);

        return new BagService(new BagClient($client));
    }
}
