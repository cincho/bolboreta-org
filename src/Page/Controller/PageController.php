<?php

declare(strict_types=1);

namespace App\Page\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/')]
    public function indexNoLocale(): Response
    {
         return $this->redirectToRoute('page_index', ['_locale' => 'en']);
    }

    #[Route('/{_locale<%app.supported_locales%>}', name: 'page_index')]
    public function index(string $_locale): Response
    {
        return $this->render('page/index.html.twig', [
            '_locale' => $_locale,
        ]);
    }
}
