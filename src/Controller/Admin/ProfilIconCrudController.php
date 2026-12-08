<?php

namespace App\Controller\Admin;

use App\Entity\ProfilIcon;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

class ProfilIconCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ProfilIcon::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            ImageField::new('url')
                ->setBasePath('uploads/images/')
                ->setUploadDir('public/uploads/images/')
                ->hideOnIndex()
                ->setUploadedFileNamePattern('[uuid].[extension]'),
            TextField::new('name'),
            TextField::new('alt'),
        ];
    }
}