<?php

namespace App\Controller;

use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    #[Route('/pages/{slug}', name: 'page_show', methods: ['GET'])]
    public function show(string $slug, PageRepository $pageRepository): Response
    {
        $page = $pageRepository->findPublishedBySlug($slug);

        if (!$page) {
            throw $this->createNotFoundException('Page introuvable.');
        }

        return $this->render('page/show.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'page' => $page,
        ]);
    }
}
