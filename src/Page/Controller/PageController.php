<?php

declare(strict_types=1);

namespace App\Page\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/', name: 'root')]
    public function root(Request $request): Response
    {
        $supported_locales = ['es', 'gl', 'en'];
        $preferred_locale = $request->getPreferredLanguage($supported_locales) ?? 'es';

        $response = $this->redirectToRoute('page_index.' . $preferred_locale);
        $response->setVary('Accept-Language');

        return $response;
    }

    #[Route('/', name: 'page_index')]
    public function index(): Response
    {
        return $this->render('page/index.html.twig');
    }

    #[Route([
        'en' => '/about-us',
        'es' => '/sobre-nosotros',
        'gl' => '/sobre-nos',
    ], name: 'page_about_us')]
    public function about(): Response
    {
        return $this->render('page/about_us.html.twig');
    }

    #[Route([
        'en' => '/cookies',
        'es' => '/cookies',
        'gl' => '/cookies',
    ], name: 'page_cookies')]
    public function cookies(): Response
    {
        return $this->render('page/cookies.html.twig');
    }

    #[Route([
        'en' => '/contact-us',
        'es' => '/contactanos',
        'gl' => '/contactanos',
    ], name: 'page_contact_us')]
    public function contactUs(): Response
    {
        return $this->render('page/contact_us.html.twig');
    }

    #[Route([
        'en' => '/license',
        'es' => '/licencia',
        'gl' => '/licenza',
    ], name: 'page_license')]
    public function license(): Response
    {
        return $this->render('page/license.html.twig');
    }
}
