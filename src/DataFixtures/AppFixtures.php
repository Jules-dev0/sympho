<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\ArticleCategory;
use App\Entity\Comment;
use App\Entity\Gallery;
use App\Entity\Image;
use App\Entity\Page;
use App\Entity\PageCategory;
use App\Entity\Tag;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = (new User())
            ->setFullName('Admin DISII')
            ->setEmail('admin@example.com')
            ->setRoles([User::ROLE_ADMIN]);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin123!'));

        $editor = (new User())
            ->setFullName('Redacteur CMS')
            ->setEmail('redacteur@example.com')
            ->setRoles([User::ROLE_REDACTEUR]);
        $editor->setPassword($this->passwordHasher->hashPassword($editor, 'Redacteur123!'));

        $reader = (new User())
            ->setFullName('Lecteur Public')
            ->setEmail('lecteur@example.com')
            ->setRoles([User::ROLE_USER]);
        $reader->setPassword($this->passwordHasher->hashPassword($reader, 'Lecteur123!'));

        $pageCategoryInstitutional = (new PageCategory())
            ->setName('Institutionnel')
            ->setSlug('institutionnel');
        $pageCategoryServices = (new PageCategory())
            ->setName('Services')
            ->setSlug('services');

        $articleCategoryTech = (new ArticleCategory())
            ->setName('Technique')
            ->setSlug('technique');
        $articleCategoryCulture = (new ArticleCategory())
            ->setName('Culture numerique')
            ->setSlug('culture-numerique');

        $tagSymfony = (new Tag())
            ->setName('Symfony')
            ->setSlug('symfony');
        $tagEasyAdmin = (new Tag())
            ->setName('EasyAdmin')
            ->setSlug('easyadmin');
        $tagCMS = (new Tag())
            ->setName('CMS')
            ->setSlug('cms');

        $galleryCampus = (new Gallery())
            ->setName('Campus numerique')
            ->setSlug('campus-numerique')
            ->setCategory('Vie du campus')
            ->setDescription('Selection de visuels pour illustrer les espaces, les echanges et les projets numeriques.');

        $galleryStudio = (new Gallery())
            ->setName('Studio editorial')
            ->setSlug('studio-editorial')
            ->setCategory('Communication')
            ->setDescription('Ressources visuelles pour habiller les pages institutionnelles et les publications du blog.');

        $imageOne = (new Image())
            ->setPath('city-lines.svg')
            ->setCaption('Perspective urbaine pour les pages institutionnelles')
            ->setGallery($galleryCampus);
        $imageTwo = (new Image())
            ->setPath('editorial-grid.svg')
            ->setCaption('Mise en page editoriale et structure modulaire')
            ->setGallery($galleryCampus);
        $imageThree = (new Image())
            ->setPath('studio-light.svg')
            ->setCaption('Ambiance studio pour les contenus du blog')
            ->setGallery($galleryStudio);

        $pageServices = (new Page())
            ->setTitle('Nos services')
            ->setSlug('nos-services')
            ->setCategory($pageCategoryServices)
            ->setGallery($galleryCampus)
            ->setAuthor($editor)
            ->setModerationStatus(Page::STATUS_PUBLISHED)
            ->setMetaDescription('Services et accompagnements proposes par la plateforme CMS Symfony.')
            ->setContent('<h2>Une base modulaire</h2><p>Le CMS gere des pages editoriales, des galeries photo et un blog complet sous Symfony 7.</p><p>Chaque contenu peut etre relu, modere et enrichi depuis EasyAdmin.</p>');

        $pageTraining = (new Page())
            ->setTitle('Parcours de formation')
            ->setSlug('parcours-de-formation')
            ->setCategory($pageCategoryServices)
            ->setParent($pageServices)
            ->setAuthor($editor)
            ->setModerationStatus(Page::STATUS_PUBLISHED)
            ->setMetaDescription('Organisation des contenus par arborescence et categories.')
            ->setContent('<h2>Organisation des pages</h2><p>Les pages peuvent etre rattachees les unes aux autres afin de construire une navigation claire et evolutive.</p>');

        $pageAbout = (new Page())
            ->setTitle('A propos du projet')
            ->setSlug('a-propos-du-projet')
            ->setCategory($pageCategoryInstitutional)
            ->setGallery($galleryStudio)
            ->setAuthor($admin)
            ->setModerationStatus(Page::STATUS_PUBLISHED)
            ->setMetaDescription('Presentation du CMS realise avec Symfony, Doctrine et EasyAdmin.')
            ->setContent('<h2>Objectif</h2><p>Ce CMS a ete concu pour centraliser la production de contenus et offrir une interface de gestion simple aux administrateurs et redacteurs.</p><p>Le front public reste leger, lisible et facile a faire evoluer.</p>');

        $articleOne = (new Article())
            ->setTitle('Mettre en place un back-office CMS avec EasyAdmin')
            ->setSlug('mettre-en-place-un-back-office-cms-avec-easyadmin')
            ->setCategory($articleCategoryTech)
            ->setAuthor($editor)
            ->setModerationStatus(Article::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('-5 days'))
            ->setMetaDescription('Exemple d article publie avec categorie, tags et moderation.')
            ->setCommentsEnabled(true)
            ->setContent('<p>EasyAdmin permet de livrer rapidement une interface d administration coherente.</p><p>Dans ce projet, il centralise la gestion des utilisateurs, pages, articles, commentaires et galeries.</p>');
        $articleOne->addTag($tagSymfony)->addTag($tagEasyAdmin)->addTag($tagCMS);

        $articleTwo = (new Article())
            ->setTitle('Modeliser un CMS modulaire avec Doctrine')
            ->setSlug('modeliser-un-cms-modulaire-avec-doctrine')
            ->setCategory($articleCategoryTech)
            ->setAuthor($admin)
            ->setModerationStatus(Article::STATUS_PUBLISHED)
            ->setPublishedAt(new \DateTimeImmutable('-2 days'))
            ->setMetaDescription('Relations Doctrine entre utilisateurs, pages, articles, tags, galeries et commentaires.')
            ->setCommentsEnabled(true)
            ->setContent('<p>Le modele de donnees repose sur des entites claires: Page, Article, Galerie, Image, Commentaire, Tag et Utilisateur.</p><p>Cette base facilite les evolutions futures et une eventuale exposition via API REST.</p>');
        $articleTwo->addTag($tagSymfony)->addTag($tagCMS);

        $articleDraft = (new Article())
            ->setTitle('Article en attente de validation')
            ->setSlug('article-en-attente-de-validation')
            ->setCategory($articleCategoryCulture)
            ->setAuthor($editor)
            ->setModerationStatus(Article::STATUS_PENDING)
            ->setCommentsEnabled(false)
            ->setContent('<p>Ce contenu reste en attente et n apparait pas sur le site public.</p>');
        $articleDraft->addTag($tagCMS);

        $approvedComment = (new Comment())
            ->setArticle($articleOne)
            ->setAuthor($reader)
            ->setStatus(Comment::STATUS_APPROVED)
            ->setContent('Interface claire, navigation simple et moderation utile pour un CMS de production.');

        $pendingComment = (new Comment())
            ->setArticle($articleTwo)
            ->setAuthor($reader)
            ->setStatus(Comment::STATUS_PENDING)
            ->setContent('Le modele de donnees semble propre. Je voudrais voir aussi la strategie de sauvegarde.');

        foreach ([
            $admin,
            $editor,
            $reader,
            $pageCategoryInstitutional,
            $pageCategoryServices,
            $articleCategoryTech,
            $articleCategoryCulture,
            $tagSymfony,
            $tagEasyAdmin,
            $tagCMS,
            $galleryCampus,
            $galleryStudio,
            $imageOne,
            $imageTwo,
            $imageThree,
            $pageServices,
            $pageTraining,
            $pageAbout,
            $articleOne,
            $articleTwo,
            $articleDraft,
            $approvedComment,
            $pendingComment,
        ] as $entity) {
            $manager->persist($entity);
        }

        $manager->flush();
    }
}
