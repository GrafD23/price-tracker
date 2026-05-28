<?php
use PHPUnit\Framework\TestCase;

class MailerTest extends TestCase {

    public function testSendMailReturnsBool() {
        $result = Mailer::sendMail('test@test.test', 'Тест', 'Тіло листа');
        $this->assertIsBool($result);
    }

    public function testSendMailReturnsTrue() {
        $result = Mailer::sendMail('test@test.test', 'Тест', '<h1>Привіт</h1>');
        $this->assertTrue($result);
    }

    public function testSendMailWithEmptyEmail() {
        $result = Mailer::sendMail('', 'Тест', 'Тіло');
        $this->assertFalse($result);
    }

    public function testSendMailWithEmptySubject() {
        $result = Mailer::sendMail('test@test.test', '', 'Тіло');
        $this->assertIsBool($result);
    }

    public function testSendMailWithHtmlBody() {
        $body = '<h2>Ціна змінилась!</h2><p>Стара ціна: 1000 грн, Нова ціна: 900 грн</p>';
        $result = Mailer::sendMail('test@test.test', 'Зміна ціни', $body);
        $this->assertTrue($result);
    }
}
?>