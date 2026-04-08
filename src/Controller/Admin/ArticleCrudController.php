<?php

namespace App\Controller\Admin;

use App\Entity\Article;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted(User::ROLE_REDACTEUR)]
class ArticleCrudController extends AbstractEditorCrudController
{
    public function __construct(
        #[Autowire(service: 'html_sanitizer.sanitizer.cms_sanitizer')]
        private readonly HtmlSanitizerInterface $cmsSanitizer,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Article::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInPlural('Articles')
            ->setEntityLabelInSingular('Article')
            ->setDefaultSort(['publishedAt' => 'DESC'])
            ->setSearchFields(['title', 'slug', 'category.name', 'author.fullName', 'tags.name']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(TextFilter::new('title'))
            ->add(EntityFilter::new('category'))
            ->add(EntityFilter::new('tags'))
            ->add(BooleanFilter::new('commentsEnabled'))
            ->add(ChoiceFilter::new('moderationStatus')->setChoices(Article::moderationChoices()));
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Contenu');
        yield TextField::new('title', 'Titre');
        yield SlugField::new('slug', 'URL')->setTargetFieldName('title');
        yield AssociationField::new('category', 'Categorie')->autocomplete();
        yield AssociationField::new('tags', 'Tags')->autocomplete();
        yield ChoiceField::new('moderationStatus', 'Statut')
            ->setChoices(Article::moderationChoices())
            ->renderAsBadges(Article::moderationBadgeMap());
        yield DateTimeField::new('publishedAt', 'Date de publication')->setRequired(false);
        yield BooleanField::new('commentsEnabled', 'Commentaires actifs');
        yield TextEditorField::new('content', 'Contenu');

        yield FormField::addFieldset('SEO et suivi');
        yield TextField::new('metaDescription', 'Meta-description')->hideOnIndex();
        yield AssociationField::new('author', 'Auteur')->hideOnForm();
        yield AssociationField::new('comments', 'Commentaires')->onlyOnDetail();
        yield DateTimeField::new('createdAt', 'Cree le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis a jour')->hideOnForm();
    }

    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof Article) {
            $this->prepareArticle($entityInstance);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof Article) {
            $this->prepareArticle($entityInstance);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function prepareArticle(Article $article): void
    {
        $article->setContent($this->cmsSanitizer->sanitize($article->getContent() ?? ''));

        if (Article::STATUS_PUBLISHED === $article->getModerationStatus() && null === $article->getPublishedAt()) {
            $article->setPublishedAt(new \DateTimeImmutable());
        }

        $user = $this->getUser();
        if ($user instanceof User && null === $article->getAuthor()) {
            $article->setAuthor($user);
        }
    }
}
