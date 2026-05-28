<?php
use PHPUnit\Framework\TestCase;

class UrlValidationTest extends TestCase {

    private string $pattern = '/^https:\/\/www\.olx\.ua\/d\/(uk\/)?obyavlenie\/[a-zA-Z0-9\-]+\.html$/';

    public function testValidUrlWithUk() {
        $url = 'https://www.olx.ua/d/uk/obyavlenie/test-123.html';
        $this->assertMatchesRegularExpression($this->pattern, $url);
    }

    public function testValidUrlWithoutUk() {
        $url = 'https://www.olx.ua/d/obyavlenie/test-123.html';
        $this->assertMatchesRegularExpression($this->pattern, $url);
    }

    public function testInvalidUrlGoogle() {
        $url = 'https://google.com';
        $this->assertDoesNotMatchRegularExpression($this->pattern, $url);
    }

    public function testInvalidUrlWithoutHtml() {
        $url = 'https://www.olx.ua/d/obyavlenie/test-123';
        $this->assertDoesNotMatchRegularExpression($this->pattern, $url);
    }

    public function testEmptyUrl() {
        $url = '';
        $this->assertDoesNotMatchRegularExpression($this->pattern, $url);
    }

    public function testUrlWithoutWww() {
        $url = 'https://olx.ua/d/obyavlenie/test-123.html';
        $this->assertDoesNotMatchRegularExpression($this->pattern, $url);
    }

    public function testUrlWithHttp() {
        $url = 'http://www.olx.ua/d/obyavlenie/test-123.html';
        $this->assertDoesNotMatchRegularExpression($this->pattern, $url);
    }
}
?>