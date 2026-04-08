<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use App\Repository\GalleryRepository;
use App\Repository\PageRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted(User::ROLE_REDACTEUR)]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly PageRepository $pageRepository,
        private readonly ArticleRepository $articleRepository,
        private readonly GalleryRepository $galleryRepository,
        private readonly CommentRepository $commentRepository,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'pageCount' => $this->pageRepository->count([]),
            'publishedPageCount' => $this->pageRepository->countPublished(),
            'articleCount' => $this->articleRepository->count([]),
            'publishedArticleCount' => $this->articleRepository->countPublished(),
            'galleryCount' => $this->galleryRepository->count([]),
            'pendingComments' => $this->commentRepository->countPending(),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('CMS DISII');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-gauge');
        yield MenuItem::linkToRoute('Voir le site', 'fa fa-globe', 'home');

        yield MenuItem::section('Contenus');
        yield MenuItem::linkTo(PageCrudController::class, 'Pages', 'fa fa-file-lines');
        yield MenuItem::linkTo(PageCategoryCrudController::class, 'Categories de page', 'fa fa-folder-tree');
        yield MenuItem::linkTo(ArticleCrudController::class, 'Articles', 'fa fa-newspaper');
        yield MenuItem::linkTo(ArticleCategoryCrudController::class, 'Categories d articles', 'fa fa-folder-open');
        yield MenuItem::linkTo(TagCrudController::class, 'Tags', 'fa fa-tags');
        yield MenuItem::linkTo(CommentCrudController::class, 'Commentaires', 'fa fa-comments');
        yield MenuItem::linkTo(GalleryCrudController::class, 'Galeries', 'fa fa-images');
        yield MenuItem::linkTo(ImageCrudController::class, 'Images', 'fa fa-image');

        yield MenuItem::section('Administration');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-users')->setPermission(User::ROLE_ADMIN);
        yield MenuItem::linkToLogout('Deconnexion', 'fa fa-right-from-bracket');
    }
}
