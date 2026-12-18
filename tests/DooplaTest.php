<?php

namespace Punksolid\Doopla\tests;

use PHPUnit\Framework\TestCase;
use Punksolid\Doopla\Doopla;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class DooplaTest extends TestCase
{
    public function testIsInstantiable()
    {
        $client = new MockHttpClient();
        $this->assertInstanceOf(
            Doopla::class,
            new Doopla($client)
        );
        $this->assertTrue(true);
    }

    public function testGetBalanceReadsTheFourthResumeBlock(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Resumen</title></head>
<body>
<div class="row">
  <div class="content-resume text-center"><p class="text-primary">$1.00</p></div>
  <div class="content-resume text-center"><p class="text-primary">$2.00</p></div>
  <div class="content-resume text-center"><p class="text-primary">$3.00</p></div>
  <div class="content-resume text-center"><p class="text-muted">Valor de la cuenta<p class="text-primary"> $12,345.67 </p></div>
  <div class="content-resume text-center"><p class="text-primary">$5.00</p></div>
</div>
</body>
</html>
HTML;

        $client = new MockHttpClient([new MockResponse($html)]);
        $doopla = new Doopla($client);

        $this->assertSame('$12,345.67', $doopla->getBalance());
    }

    public function testGetAccountValue()
    {
        $this->markTestSkipped('For easy real requests purposes');
        $client = HttpClient::create();
        $doopla = new Doopla($client);
        $doopla->setEmail('');
        $doopla->setPassword('');
        $doopla->login();

        dd($doopla->getBalance());
    }
}
