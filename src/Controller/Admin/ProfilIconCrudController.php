<?php

namespace App\Controller\Admin;

use App\Entity\ProfilIcon;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProfilIconCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ProfilIcon::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('url'),
            TextField::new('name'),
            TextField::new('alt'),
        ];
    }
}