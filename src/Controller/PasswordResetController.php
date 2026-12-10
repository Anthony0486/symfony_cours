<?php

namespace App\Controller;

use App\Form\ForgotPasswordType;
use App\Service\PasswordResetService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;


class PasswordResetController extends AbstractController
{
    public function __construct(
       private PasswordResetService $passwordResetService,
    private readonly ResetPasswordHelperInterface $resetPasswordHelper
    ){}
    #[Route('/forgot-password', name: 'app_forgot_password', methods: ['GET', 'POST'])]
    public function request(Request $request): Response
    {
        $form = $this->createForm(ForgotPasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->getData()['email'];
            $this->passwordResetService->requestReset($email);

            return $this->redirectToRoute('app_forgot_password_sent');
        }

        return $this->render('security/forgot_password.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/forgot-password/sent', name: 'app_forgot_password_sent', methods: ['GET'])]
    public function sent(): Response
    {
        return $this->render('security/forgot_password_sent.html.twig');
    }
    #[Route('/reset-password/link/{token}', name: 'app_reset_password_link', methods: ['GET'])]
public function link(string $token, Request $request): Response
{
    $request->getSession()->set('password_reset_token', $token);
    $response = $this->redirectToRoute('app_reset_password');
    $response->headers->set('Referrer-Policy', 'no-referrer');
    $response->headers->set('Cache-Control', 'no-store');

    return $response;
}

#[Route('/reset-password', name: 'app_reset_password', methods: ['GET', 'POST'])]
public function reset(Request $request): Response
{   
    $token = $this->resetPasswordHelper->validateTokenAndFetchUser($token);
    // TODO : vérifier le jeton et traiter le formulaire à l'étape 8.

    return new Response('Formulaire à construire');
}
}