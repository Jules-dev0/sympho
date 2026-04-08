<?php

namespace App\Controller;

use App\Repository\GalleryRepository;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/galeries')]
class GalleryController extends AbstractController
{
    #[Route('', name: 'gallery_index', methods: ['GET'])]
    public function index(GalleryRepository $galleryRepository, PageRepository $pageRepository): Response
    {
        return $this->render('gallery/index.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'galleries' => $galleryRepository->findAllOrdered(),
        ]);
    }

    #[Route('/{slug}', name: 'gallery_show', methods: ['GET'])]
    public function show(string $slug, GalleryRepository $galleryRepository, PageRepository $pageRepository): Response
    {
        $gallery = $galleryRepository->findOneWithImagesBySlug($slug);

        if (!$gallery) {
            throw $this->createNotFoundException('Galerie introuvable.');
        }

        return $this->render('gallery/show.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'gallery' => $gallery,
        ]);
    }
}
