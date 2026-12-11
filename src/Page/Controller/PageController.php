<?php

declare(strict_types=1);

namespace App\Page\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/', name: 'page_index')]
    public function index(): Response
    {
        return $this->render('page/index.html.twig');
    }

    #[Route([
        'en' => 'about',
        'es' => 'sobre-nosotros',
        'gl' => 'acerca-de-nos',
    ], name: 'page_about')]
    public function about(): Response
    {
        return $this->render('page/about.html.twig');
    }
}
