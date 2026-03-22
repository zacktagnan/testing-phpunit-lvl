<?php

namespace Tests\Utils;

// use PHPUnit\Framework\TestCase as FrameworkTestCase;

use App\Models\User;
use Illuminate\Testing\TestResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as TestingTestCase;

// class TestCase extends FrameworkTestCase
class TestCase extends TestingTestCase
{
    use RefreshDatabase;
    // use DatabaseTransactions;

    protected $seed = true;

    protected function assertStringEncryption(string $encryptedString): void
    {
        $preffix = 'ZA';
        $suffix = 'CK';
        $this->assertStringStartsWith($preffix, $encryptedString);
        $this->assertStringEndsWith($suffix, $encryptedString);
    }

    public function getUserAdmin(): User
    {
        return User::where(
            'email',
            'admin@test.es',
            // 'user@test.es',
        )->first();
    }

    public function assertJsonValidResponse(TestResponse $response): void
    {
        $response->assertJsonStructure([
            'status',
            'message',
            'data',
            'error',
        ]);
    }
}
