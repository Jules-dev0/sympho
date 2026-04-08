<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(User::ROLE_REDACTEUR)]
class CommentCrudController extends AbstractEditorCrudController
{
    public static function getEntityFqcn(): string
    {
        return Comment::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInPlural('Commentaires')
            ->setEntityLabelInSingular('Commentaire')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['content', 'article.title', 'author.fullName']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return parent::configureActions($actions)
            ->disable(Action::NEW);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('article'))
            ->add(EntityFilter::new('author'))
            ->add(ChoiceFilter::new('status')->setChoices(Comment::statusChoices()));
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('article', 'Article')->autocomplete();
        yield AssociationField::new('author', 'Auteur')->setRequired(false);
        yield ChoiceField::new('status', 'Statut')
            ->setChoices(Comment::statusChoices())
            ->renderAsBadges(Comment::statusBadgeMap());
        yield TextareaField::new('content', 'Contenu');
        yield DateTimeField::new('createdAt', 'Cree le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis a jour')->hideOnForm();
    }
}
