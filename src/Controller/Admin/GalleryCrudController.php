<?php

namespace App\Controller\Admin;

use App\Entity\Gallery;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(User::ROLE_REDACTEUR)]
class GalleryCrudController extends AbstractEditorCrudController
{
    public static function getEntityFqcn(): string
    {
        return Gallery::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInPlural('Galeries')
            ->setEntityLabelInSingular('Galerie')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['name', 'slug', 'category']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(TextFilter::new('name'))
            ->add(TextFilter::new('category'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Presentation');
        yield TextField::new('name', 'Nom');
        yield SlugField::new('slug', 'Slug')->setTargetFieldName('name');
        yield TextField::new('category', 'Categorie');
        yield TextareaField::new('description', 'Description')->hideOnIndex();

        yield FormField::addFieldset('Relations');
        yield IntegerField::new('imageCount', 'Nombre d images')->onlyOnIndex();
        yield AssociationField::new('images', 'Images')->onlyOnDetail();
        yield AssociationField::new('pages', 'Pages liees')->onlyOnDetail();
        yield DateTimeField::new('createdAt', 'Creee le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mise a jour')->hideOnForm();
    }
}
