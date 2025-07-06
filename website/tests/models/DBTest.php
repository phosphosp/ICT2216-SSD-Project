<?php
use PHPUnit\Framework\TestCase;
use Alimama\Models\DB;

class DBTest extends TestCase
{
    public function testDatabaseConnection()
    {
        $conn = DB::getConnection();

        // check mysqli instance
        $this->assertInstanceOf(\mysqli::class, $conn);

        // check connection has no error
        $this->assertSame(0, $conn->connect_errno);
    }
}
