<?php

declare(strict_types=1);

namespace App\Tests\Page\Controller;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\RouterInterface;

class PageControllerTest extends WebTestCase
{
    #[DataProvider('pageDataProvider')]
    public function testPageLoads(string $name): void
    {
        $client = static::createClient();
        /** @var RouterInterface $router */
        $router = static::getContainer()->get(RouterInterface::class);

        $url = $router->generate($name);
        $client->request('GET', $url);

        $status_code = $client->getResponse()->getStatusCode();

        $this->assertEquals(200, $status_code);
    }

    public static function pageDataProvider(): Generator
    {
        yield 'Root' => ['root'];
        yield 'Index (en)' => ['page_index.en'];
        yield 'Index (es)' => ['page_index.es'];
        yield 'Index (gl)' => ['page_index.gl'];
        yield 'About us (en)' => ['page_about_us.en'];
        yield 'About us (es)' => ['page_about_us.es'];
        yield 'About us (gl)' => ['page_about_us.gl'];
        yield 'AI (en)' => ['page_ai.en'];
        yield 'AI (es)' => ['page_ai.es'];
        yield 'AI (gl)' => ['page_ai.gl'];
        yield 'Apps (en)' => ['page_apps.en'];
        yield 'Apps (es)' => ['page_apps.es'];
        yield 'Apps (gl)' => ['page_apps.gl'];
        yield 'Community (en)' => ['page_community.en'];
        yield 'Community (es)' => ['page_community.es'];
        yield 'Community (gl)' => ['page_community.gl'];
        yield 'Contact us (en)' => ['page_contact_us.en'];
        yield 'Contact us (es)' => ['page_contact_us.es'];
        yield 'Contact us (gl)' => ['page_contact_us.gl'];
        yield 'Cookies (en)' => ['page_cookies.en'];
        yield 'Cookies (es)' => ['page_cookies.es'];
        yield 'Cookies (gl)' => ['page_cookies.gl'];
        yield 'License (en)' => ['page_license.en'];
        yield 'License (es)' => ['page_license.es'];
        yield 'License (gl)' => ['page_license.gl'];
        yield 'Privacy policy (en)' => ['page_privacy_policy.en'];
        yield 'Privacy policy (es)' => ['page_privacy_policy.es'];
        yield 'Privacy policy (gl)' => ['page_privacy_policy.gl'];
        yield 'Terms (en)' => ['page_terms.en'];
        yield 'Terms (es)' => ['page_terms.es'];
        yield 'Terms (gl)' => ['page_terms.gl'];
        yield 'Websites (en)' => ['page_websites.en'];
        yield 'Websites (es)' => ['page_websites.es'];
        yield 'Websites (gl)' => ['page_websites.gl'];
        yield 'Root (en)' => ['root.en'];
        yield 'Root (es)' => ['root.es'];
        yield 'Root (gl)' => ['root.gl'];
    }
}
