<?php
use PHPUnit\Framework\TestCase;

class ParsAdvertsTest extends TestCase {

    public function testPriceCleanFromString() {
        $priceRaw   = '1 500 грн';
        $priceClean = (float)preg_replace('/[^\d]/', '', $priceRaw);
        $this->assertEquals(1500.0, $priceClean);
    }

    public function testPriceCleanWithDots() {
        $priceRaw   = '25.000 грн';
        $priceClean = (float)preg_replace('/[^\d]/', '', $priceRaw);
        $this->assertEquals(25000.0, $priceClean);
    }

    public function testPriceCleanZero() {
        $priceRaw   = 'Безкоштовно';
        $priceClean = (float)preg_replace('/[^\d]/', '', $priceRaw);
        $this->assertEquals(0.0, $priceClean);
    }

    public function testPriceCleanEmptyString() {
        $priceRaw   = '';
        $priceClean = (float)preg_replace('/[^\d]/', '', $priceRaw);
        $this->assertEquals(0.0, $priceClean);
    }

    public function testLockFileCreated() {
        $lockFile = __DIR__ . '/../tmp/test.lock';
        file_put_contents($lockFile, time());
        $this->assertFileExists($lockFile);
        unlink($lockFile);
    }

    public function testLockFileDeleted() {
        $lockFile = __DIR__ . '/../tmp/test.lock';
        file_put_contents($lockFile, time());
        unlink($lockFile);
        $this->assertFileDoesNotExist($lockFile);
    }

    public function testUsersJsonDecode() {
        $json  = '[1, 2, 3]';
        $users = json_decode($json, true);
        $this->assertCount(3, $users);
        $this->assertEquals([1, 2, 3], $users);
    }

    public function testUsersJsonNull() {
        $users = null ? json_decode(null, true) : [];
        $this->assertIsArray($users);
        $this->assertEmpty($users);
    }

    public function testPriceChangedDetection() {
        $oldPrice = 1500.0;
        $newPrice = 1200.0;
        $this->assertNotEquals($oldPrice, $newPrice);
    }

    public function testPriceNotChanged() {
        $oldPrice = 1500.0;
        $newPrice = 1500.0;
        $this->assertEquals($oldPrice, $newPrice);
    }
}
?>