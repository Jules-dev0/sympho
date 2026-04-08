<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Comment;
use App\Entity\User;
use App\Form\CommentType;
use App\Repository\ArticleRepository;
use App\Repository\CommentRepository;
use App\Repository\PageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/blog')]
class BlogController extends AbstractController
{
    #[Route('', name: 'blog_index', methods: ['GET'])]
    public function index(ArticleRepository $articleRepository, PageRepository $pageRepository): Response
    {
        return $this->render('blog/index.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'articles' => $articleRepository->findAllPublished(),
        ]);
    }

    #[Route('/{slug}', name: 'blog_show', methods: ['GET'])]
    public function show(
        string $slug,
        ArticleRepository $articleRepository,
        CommentRepository $commentRepository,
        PageRepository $pageRepository,
    ): Response {
        $article = $articleRepository->findPublishedBySlug($slug);

        if (!$article) {
            throw $this->createNotFoundException('Article introuvable.');
        }

        $commentForm = $this->createForm(CommentType::class, new Comment(), [
            'action' => $this->generateUrl('blog_comment', ['slug' => $article->getSlug()]),
        ]);

        return $this->render('blog/show.html.twig', [
            'navigationPages' => $pageRepository->findNavigationPages(),
            'article' => $article,
            'comments' => $commentRepository->findApprovedForArticle($article),
            'commentForm' => $commentForm,
        ]);
    }

    #[IsGranted(User::ROLE_USER)]
    #[Route('/{slug}/commentaires', name: 'blog_comment', methods: ['POST'])]
    public function comment(
        string $slug,
        Request $request,
        ArticleRepository $articleRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $article = $articleRepository->findPublishedBySlug($slug);

        if (!$article) {
            throw $this->createNotFoundException('Article introuvable.');
        }

        if (!$article->isCommentsEnabled()) {
            $this->addFlash('warning', 'Les commentaires sont desactives pour cet article.');

            return $this->redirectToRoute('blog_show', ['slug' => $article->getSlug()]);
        }

        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $comment
                ->setArticle($article)
                ->setAuthor($this->getUser())
                ->setStatus(Comment::STATUS_PENDING);

            $entityManager->persist($comment);
            $entityManager->flush();

            $this->addFlash('success', 'Votre commentaire a ete envoye pour moderation.');
        } else {
            $this->addFlash('danger', 'Le commentaire ne peut pas etre enregistre en l etat.');
        }

        return $this->redirectToRoute('blog_show', ['slug' => $article->getSlug()]);
    }
}
