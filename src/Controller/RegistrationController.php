<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Service\UserService;
use App\Service\EmailService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class RegistrationController extends AbstractController
{
    public function __construct(
        private readonly UserService $userService,
        private readonly EmailService $emailService
    ) {
    }
    #[Route('/register', name: 'app_register')]
    public function register(Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //Récupération du fichier 
            $file = $form->get('icon')->getData();

            //Appel des service
            $flash = $this->userService->create($user, $file);

            $this->addFlash($flash["type"], $flash["message"]);

            if ('success' === $flash['type']) {
                $mailFlash = $this->emailService->sendEmail($user);
                $this->addFlash($mailFlash['type'], $mailFlash['message']);
            }
            ;

            return $this->redirectToRoute('app_home');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
