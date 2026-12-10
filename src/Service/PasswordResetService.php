<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ResetPasswordRequestRepository;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;


class PasswordResetService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly ResetPasswordHelperInterface $resetPasswordHelper,
        private readonly UserService $userService,
        private readonly EmailService $emailService,
        private readonly UrlGeneratorInterface $urlGenerator,
        #[Autowire('%env(APP_RESET_ORIGIN)%')]
        private readonly string $resetOrigin,
        private readonly EntityManagerInterface $em,
        private readonly ResetPasswordRequestRepository $resetPasswordRequestRepository,
    ) {}

    public function requestReset(string $email): void
    {       
        $user = $this->userRepository->findOneBy(['email' => $email]);
        if (null === $user) {
            return;
        }
        try {
            $resetToken = $this->resetPasswordHelper->generateResetToken($user);
        } catch (ResetPasswordExceptionInterface) {

            // Exemple : nouvelle demande trop rapprochée.
            // Ne pas révéler cette information à l'utilisateur anonyme.
            return;
        }
        $path = $this->urlGenerator->generate(
            'app_reset_password_link',
            ['token' => $resetToken->getToken()],
            UrlGeneratorInterface::ABSOLUTE_PATH
        );
        $resetUrl = rtrim($this->resetOrigin, '/') . $path;
        $this->emailService->sendResetPasswordEmail($user, $resetUrl);
    }
    public function validateToken(string $token): User
{
    $user = $this->resetPasswordHelper->validateTokenAndFetchUser($token);
    if (!$user instanceof User) {
        throw new \LogicException('Type utilisateur inattendu.');
    }
    return $user;
}

public function resetPassword(string $token, string $plainPassword): void
{
    $this->em->wrapInTransaction(function () use ($token, $plainPassword): void {
        $user = $this->validateToken($token);

        $result = $this->userService->changePassword($user, $plainPassword);
        if ('success' !== $result['type']) {
            throw new \RuntimeException($result['message']);
        }

        $this->resetPasswordRequestRepository->removeRequests($user);
    });
}
}