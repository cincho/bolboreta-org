<?php

declare(strict_types=1);

namespace App\Crm\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class IndexController extends AbstractController
{
    #[Route([
        'en' => '/client',
        'es' => '/cliente',
        'gl' => '/cliente',
    ], name: 'crm_index')]
    //#[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        return $this->render('crm/index.html.twig');
    }
}
