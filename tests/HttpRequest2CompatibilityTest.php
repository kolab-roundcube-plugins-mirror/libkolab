<?php

/**
 * HTTP_Request2 compatibility tests
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 */

class HttpRequest2CompatibilityTest extends PHPUnit\Framework\TestCase
{
    public function test_request_api_used_by_libkolab()
    {
        $request = new HTTP_Request2();

        $this->assertTrue(class_exists('HTTP_Request2_Adapter_Curl'));
        $this->assertSame($request, $request->setConfig([
            'adapter' => 'HTTP_Request2_Adapter_Curl',
            'connect_timeout' => 1,
        ]));
        $this->assertSame($request, $request->setHeader('X-Test', 'libkolab'));
        $this->assertSame($request, $request->setBody('request body'));
        $this->assertSame($request, $request->setUrl('http://127.0.0.1/'));
        $this->assertSame($request, $request->setMethod(HTTP_Request2::METHOD_POST));
        $this->assertSame($request, $request->setAuth('example-user', 'example-credential'));

        $headers = $request->getHeaders();
        $this->assertArrayHasKey('x-test', $headers);
        $this->assertSame('libkolab', $headers['x-test']);
        $this->assertSame('request body', $request->getBody());
        $this->assertSame('http://127.0.0.1/', (string) $request->getUrl());
        $this->assertSame(HTTP_Request2::METHOD_POST, $request->getMethod());
        $this->assertTrue(method_exists($request, 'send'));
    }

    public function test_response_api_used_by_libkolab()
    {
        $response = new HTTP_Request2_Response('HTTP/1.1 200 OK', false);
        $response->parseHeaderLine("Content-Type: text/plain\r\n");
        $response->parseHeaderLine("\r\n");
        $response->appendBody('response body');

        $this->assertSame(200, $response->getStatus());
        $this->assertSame('OK', $response->getReasonPhrase());
        $this->assertSame('text/plain', $response->getHeader('Content-Type'));
        $this->assertSame('response body', $response->getBody());
    }
}
