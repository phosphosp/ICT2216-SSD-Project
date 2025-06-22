<?php
use PHPUnit\Framework\TestCase;
use Alimama\Models\Session;

class SessionTest extends TestCase
{
    // Sample test to check if the session is started
    public function testSessionStarts()
    {
        Session::start();
        $this->assertSame(PHP_SESSION_ACTIVE, session_status());
    }
}