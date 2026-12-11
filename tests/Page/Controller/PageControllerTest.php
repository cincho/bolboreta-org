<?php

declare(strict_types=1);

namespace App\Tests\Page\Controller;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class PageControllerTest extends WebTestCase
{
    #[DataProvider('localeDataProvider')]
    public function testIndex(string $locale): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/' . $locale);

        $this->assertResponseIsSuccessful();
    }

    public static function localeDataProvider(): Generator
    {
        yield 'English' => ['en'];
        yield 'Spanish' => ['es'];
        yield 'Galician' => ['gl'];
    }
}
