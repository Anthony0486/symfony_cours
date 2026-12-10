<?php

namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use App\Entity\User;

class EmailService
{
    public function __construct(
        private readonly MailerInterface $mailer
    ) {
    }
    public function sendEmail(?User $user = null): array
    {

        $email = new TemplatedEmail()
            ->from('hello@example.com')
            ->to($user?->getEmail() ?? 'you@example.com')
            //->cc('cc@example.com')
            //->bcc('bcc@example.com')
            //->replyTo('fabien@example.com')
            //->priority(Email::PRIORITY_HIGH)
            ->subject('Time for Symfony Mailer!')
            ->htmlTemplate('email/email.html.twig')
            ->context([
                'expediteur' => "Easy Book",
                'destinataire' => $user?->getFirstname() ?? 'Personne'
            ]);
        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $t) {
            return ['type' => 'danger', 'message' => $t->getMessage()];
        }
        return ['type' => 'success', 'message' => 'Email envoyé avec succès.'];
    }
}