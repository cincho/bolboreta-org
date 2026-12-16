<?php

declare(strict_types=1);

namespace App\Crm\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class AuthController extends AbstractController
{
    #[Route([
        'en' => '/login',
        'es' => '/iniciar-sesion',
        'gl' => '/iniciar-sesion',
    ], name: 'crm_login')]
    public function index(AuthenticationUtils $authentication_utils): Response
    {
        $error = $authentication_utils->getLastAuthenticationError();
        $last_username = $authentication_utils->getLastUsername();

        return $this->render('crm/login.html.twig', [
            'last_username' => $last_username,
            'error'         => $error,
        ]);
    }
}
