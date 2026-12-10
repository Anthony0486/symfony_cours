<?php

namespace App\Controller;

use App\Form\ForgotPasswordType;
use App\Service\PasswordResetService;
use App\Form\ChangePasswordType;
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
    $session = $request->getSession();
    $token = $session->get('password_reset_token');

    if (!\is_string($token) || '' === $token) {
        $this->addFlash('danger', 'Lien de réinitialisation invalide ou expiré.');

        return $this->redirectToRoute('app_forgot_password');
    }

    try {
        $this->passwordResetService->validateToken($token);
    } catch (ResetPasswordExceptionInterface) {
        $session->remove('password_reset_token');
        $this->addFlash('danger', 'Lien de réinitialisation invalide ou expiré.');

        return $this->redirectToRoute('app_forgot_password');
    }

    $form = $this->createForm(ChangePasswordType::class);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        /** @var string $plainPassword */
        $plainPassword = $form->get('plainPassword')->getData();

        try {
            $this->passwordResetService->resetPassword($token, $plainPassword);
        } catch (ResetPasswordExceptionInterface) {
            $session->remove('password_reset_token');
            $this->addFlash('danger', 'Lien de réinitialisation invalide ou expiré.');

            return $this->redirectToRoute('app_forgot_password');
        }

        $session->remove('password_reset_token');
        $this->addFlash('success', 'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.');

        return $this->redirectToRoute('app_login');
    }

    $response = $this->render('security/reset_password.html.twig', [
        'form' => $form,
    ]);
    $response->headers->set('Cache-Control', 'no-store');

    return $response;
}
}