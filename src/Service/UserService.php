<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\UploadFileService;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        private readonly ValidatorInterface $validator,
        private readonly UploadFileService $upload,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {}
        public function getUsers(): array
    {
        return $this->userRepository->findAll() ?? [];
    }
    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function refreshUser(User $user): void
    {
        $this->em->refresh($user);
    }

    public function create(User $user, ?UploadedFile $file = null): array
    {
        //Setter le nom de l'image
        $user->setIcon('profil.png');

        //Erreur de validations
        $errors = $this->validator->validate($user);

        //Test si on a des erreurs de validation
        if(count($errors) > 0) {
            //récupération du premier message d'erreur
            return ["type"=>"warning", "message" =>$errors[0]->getMessage()];
        }

        //Récupération du fichier
        if ($file) {
            try { 
                //Appel du service
                $newFilename = $this->upload->upload($file);
                //Set du nom du fichier renommé
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                return ["type" => "warning", "message" => $e->getMessage()];
            }
        }
        
        try {
            //persister
            $this->em->persist($user);
            //flush
            $this->em->flush();

        } catch (ORMException $or) {

            return ["type" => "danger", "message" => "Enregistrement impossible"];
        }

        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été ajouté"];
    }

    public function update(User $user, ?UploadedFile $file = null): array
    {
        $errors = $this->validator->validate($user);

        if (count($errors) > 0) {
            $this->em->refresh($user);

            return ['type' => 'warning', 'message' => $errors[0]->getMessage()];
        }

        if ($file) {
            try {
                $newFilename = $this->upload->upload($file);
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                $this->em->refresh($user);

                return ['type' => 'warning', 'message' => $e->getMessage()];
            }
        }

        try {
            $this->em->flush();
        } catch (UniqueConstraintViolationException $e) {
            $this->em->refresh($user);

            return ['type' => 'danger', 'message' => 'Cette adresse e-mail est déjà utilisée par un autre compte.'];
        } catch (ORMException $or) {
            $this->em->refresh($user);

            return ['type' => 'danger', 'message' => 'Enregistrement impossible'];
        }

        return ['type' => 'success', 'message' => 'Profil mis à jour avec succès.'];
    }

    public function changePassword(User $user, string $plainPassword): array
    {
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        try {
            $this->em->flush();
        } catch (ORMException) {
            $this->em->refresh($user);

            return ['type' => 'danger', 'message' => 'Modification du mot de passe impossible.'];
        }

        return ['type' => 'success', 'message' => 'Le mot de passe de ' . $user->getEmail() . ' a été modifié.'];
    }
}