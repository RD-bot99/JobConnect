<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        $testPassword = bin2hex(random_bytes(32));
        putenv('ADMIN_PASSWORD='.$testPassword);
        putenv('DEMO_ACCOUNT_PASSWORD='.$testPassword);
        $_ENV['ADMIN_PASSWORD'] = $testPassword;
        $_ENV['DEMO_ACCOUNT_PASSWORD'] = $testPassword;
        $_SERVER['ADMIN_PASSWORD'] = $testPassword;
        $_SERVER['DEMO_ACCOUNT_PASSWORD'] = $testPassword;

        parent::setUp();
    }
}
