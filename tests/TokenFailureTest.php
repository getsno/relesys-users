<?php

namespace Getsno\Relesys\Tests;

use Getsno\Relesys\HttpClient\HttpClient;
use Getsno\Relesys\Exceptions\RelesysHttpClientException;
use Illuminate\Support\Facades\Http;

class TokenFailureTest extends TestCase
{
    public function test_failed_token_request_throws_relesys_exception_without_failed_request(): void
    {
        Http::fake([
            'api.relesysapp.net/login/oauth/authorize' => Http::response(['error' => 'temporarily_unavailable'], 504),
        ]);

        $client = new HttpClient(self::TEST_CLIENT_ID, self::TEST_CLIENT_SECRET);

        try {
            $client->get('users/00000000-0000-0000-0000-000000000001');
            $this->fail('Expected RelesysHttpClientException');
        } catch (RelesysHttpClientException $e) {
            $this->assertSame(504, $e->getCode());
            $this->assertStringContainsString('Failed to get Bearer token: temporarily_unavailable', $e->getMessage());
            $this->assertNull($e->failedRequest);
        }
    }
}
