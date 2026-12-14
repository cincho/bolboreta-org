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
        'en' => '/artificial-intelligence',
        'es' => '/inteligencia-artificial',
        'gl' => '/intelixencia-artificial',
    ], name: 'page_ai')]
    public function ai(): Response
    {
        return $this->render('page/ai.html.twig');
    }

    #[Route([
        'en' => '/apps',
        'es' => '/aplicaciones',
        'gl' => '/aplicacions',
    ], name: 'page_apps')]
    public function apps(): Response
    {
        return $this->render('page/apps.html.twig');
    }

    #[Route([
        'en' => '/community',
        'es' => '/comunidad',
        'gl' => '/comunidade',
    ], name: 'page_community')]
    public function community(): Response
    {
        return $this->render('page/community.html.twig');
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
        'en' => '/cookies',
        'es' => '/cookies',
        'gl' => '/cookies',
    ], name: 'page_cookies')]
    public function cookies(): Response
    {
        return $this->render('page/cookies.html.twig');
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

    #[Route([
        'en' => '/privacy-policy',
        'es' => '/politica-de-privacidad',
        'gl' => '/politica-de-privacidade',
    ], name: 'page_privacy_policy')]
    public function privacyPolicy(): Response
    {
        return $this->render('page/privacy_policy.html.twig');
    }

    #[Route([
        'en' => '/terms-and-conditions',
        'es' => '/terminos-y-condiciones',
        'gl' => '/terminos-e-condicions',
    ], name: 'page_terms')]
    public function terms(): Response
    {
        return $this->render('page/terms.html.twig');
    }

    #[Route([
        'en' => '/websites',
        'es' => '/paginas-web',
        'gl' => '/paxinas-web',
    ], name: 'page_websites')]
    public function websites(): Response
    {
        return $this->render('page/websites.html.twig');
    }
}
