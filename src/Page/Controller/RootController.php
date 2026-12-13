<?php

declare(strict_types=1);

namespace App\Page\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RootController extends AbstractController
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
}
