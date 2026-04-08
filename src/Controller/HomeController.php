<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use App\Repository\GalleryRepository;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(
        PageRepository $pageRepository,
        ArticleRepository $articleRepository,
        GalleryRepository $galleryRepository,
    ): Response {
        return $this->render('home/index.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'latestPages' => array_slice($pageRepository->findNavigationPages(), 0, 3),
            'latestArticles' => $articleRepository->findLatestPublished(3),
            'latestGalleries' => $galleryRepository->findLatest(3),
        ]);
    }
}
