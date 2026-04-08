<?php

namespace App\Controller\Admin;

use App\Entity\Image;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\File;

#[IsGranted(User::ROLE_REDACTEUR)]
class ImageCrudController extends AbstractEditorCrudController
{
    public static function getEntityFqcn(): string
    {
        return Image::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInPlural('Images')
            ->setEntityLabelInSingular('Image')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['caption', 'path', 'gallery.name']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('gallery'))
            ->add(TextFilter::new('caption'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('gallery', 'Galerie')->autocomplete();
        yield ImageField::new('path', 'Fichier')
            ->setBasePath('uploads/gallery')
            ->setUploadDir('public/uploads/gallery')
            ->setUploadedFileNamePattern('[slug]-[timestamp].[extension]')
            ->setFileConstraints([
                new File([
                    'maxSize' => '5M',
                    'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'],
                ]),
            ]);
        yield TextField::new('caption', 'Legende')->setRequired(false);
        yield DateTimeField::new('createdAt', 'Ajoutee le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mise a jour')->hideOnForm();
    }
}
