<?php
use PHPUnit\Framework\TestCase;

class DbTest extends TestCase {

    public function testConnectionReturnsMySQL() {
        $db = DB::getConnection();
        $this->assertInstanceOf(mysqli::class, $db);
    }

    public function testConnectionIsSingleton() {
        $db1 = DB::getConnection();
        $db2 = DB::getConnection();
        $this->assertSame($db1, $db2);
    }

    public function testConnectionIsAlive() {
        $db = DB::getConnection();
        $this->assertTrue($db->ping());
    }

    public function testCanExecuteQuery() {
        $db = DB::getConnection();
        $result = $db->query("SELECT 1 as test");
        $row = $result->fetch_assoc();
        $this->assertEquals(1, $row['test']);
    }
}
?>