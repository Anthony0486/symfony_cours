<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Service\UserService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use App\Form\ChangePasswordType;

class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly UserService $userService,
    ) {
    }
    public static function getEntityFqcn(): string
    {
        return User::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('firstname'),
            TextField::new('lastname'),
            EmailField::new('email'),
            TextField::new('password')
                ->setFormType(RepeatedType::class)
                ->setFormTypeOptions(
                    [
                        'type' => PasswordType::class,
                        'first_options' => [
                            'label' => 'Password',
                            'hash_property_path' => 'password',
                        ],
                        'second_options' => ['label' => 'Confirm'],
                        'mapped' => false,
                    ]
                )
                //Permet d'afficher et editer le/les champs uniquement en mode création
                ->onlyWhenCreating(),
            ImageField::new('icon')
                ->setBasePath('uploads/images/')
                ->setUploadDir('public/uploads/images/')
                ->hideOnIndex()
                ->setUploadedFileNamePattern('[uuid].[extension]'),
            AssociationField::new('profilIcon', 'Image de profil')
                ->renderAsEmbeddedForm(ProfilIconCrudController::class, "create_profilIcon_inside_an_user", "edit_profilIcon_inside_an_user"),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPageTitle('index', 'Liste des utilisateurs')
            ->setPageTitle('edit', 'Modifier l\'utilisateur')
            ->setPageTitle('new', 'Ajouter un utilisateurs');

    }
    public function configureActions(Actions $actions): Actions
    {
        $changePassword = Action::new('changePassword', 'Modifier le mot de passe', 'fa fa-key')
            ->linkToCrudAction('changePassword');

        return $actions
            ->update(Crud::PAGE_INDEX, Action::NEW , function (Action $action) {
                return $action->setIcon('fa fa-plus')->setLabel('Ajouter une utilisateurs');
            })
            ->update(Crud::PAGE_INDEX, Action::EDIT, function (Action $action) {
                return $action->setIcon('')->setLabel('Détails');
            })
            ->add(Crud::PAGE_INDEX, $changePassword)->setPermission(Action::DELETE, 'ROLE_ADMIN')
            ->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, function (Action $action) {
                return $action->setIcon('')->setLabel('Sauvegarder les changements');
            })
            ->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE, function (Action $action) {
                return $action->setIcon('fa fa-pen')->setLabel('Sauvegarder');
            })
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, function (Action $action) {
                return $action->setIcon('')->setLabel('Ajouter un nouveau');
            })
            ->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, function (Action $action) {
                return $action->setIcon('')->setLabel('Ajouter');
            });
    }

    #[AdminRoute(
        path: '/{id}/change-password',
        name: 'change_password',
        options: ['methods' => ['GET', 'POST']]
    )]
    #[IsGranted('ROLE_ADMIN')]
    public function changePassword(
        #[MapEntity(id: 'id')] User $user,
        Request $request
    ): Response {
        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();
            $flash = $this->userService->changePassword($user, $plainPassword);

            $this->addFlash($flash['type'], $flash['message']);

            return $this->redirectToRoute('admin_user_index');
        }
        return $this->render('admin/user/change_password.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }
}
