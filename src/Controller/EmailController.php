<?php

namespace App\Controller;

use App\Service\EmailService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EmailController extends AbstractController
{
    public function __construct(
        private readonly EmailService $emailService,
    ) {
    }

    #[Route('/email', name: 'app_email')]
    public function sendEmail(): Response
    {
        $flash = $this->emailService->sendEmail();
        $this->addFlash($flash['type'], $flash['message']);

        return $this->render('email/index.html.twig', [
            'controller_name' => 'EmailController',
        ]);
    }
}