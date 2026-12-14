<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\User;
use App\Form\CommentaireType;//nst7a9oha le createform w editform
use App\Repository\CommentaireRepository;//nsta3mlouh bch njibou les commentaires men la base de donnees
use Doctrine\ORM\EntityManagerInterface;//hetha mas2oul 3ali f doctrine f persistance w flush w remove
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
//l controller herite men abstractcontroller w ykoun 3andha les methodes mta3 render 
//w redirectToRoute wla getUser wla createform wla createAccessDeniedException 
//wla denyAccessUnlessGranted wla isCsrfTokenValid wla createNotFoundException
use Symfony\Component\HttpFoundation\Request;//l7aja li jaya mel navigateur
use Symfony\Component\HttpFoundation\Response;//el reponse eli symfony bch yraja3ha lel navigateur
use Symfony\Component\Routing\Attribute\Route;

#[Route('/commentaire')]
final class CommentaireController extends AbstractController
{
    #[Route(name: 'app_commentaire_index', methods: ['GET'])]
    public function index(CommentaireRepository $repo): Response
    {
        return $this->render('commentaire/index.html.twig', 
        ['commentaires' => $repo->findAll()]);//njibou les commentaires men la base de donnees w n'affichihom f index.html.twig
    }

    #[Route('/new', name: 'app_commentaire_new', methods: ['GET', 'POST'])]
    public function new(): Response
    {
        throw $this->createNotFoundException('Les commentaires doivent être ajoutés depuis une question.');
        //5tr el cmntr lnna lazm marbout b question 
    }

    #[Route('/{id}', name: 'app_commentaire_show', methods: ['GET'])]
    public function show(Commentaire $commentaire): Response
    {
        return $this->render('commentaire/show.html.twig', ['commentaire' => $commentaire]);
    }

    #[Route('/{id}/edit', name: 'app_commentaire_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Commentaire $commentaire, EntityManagerInterface $em): Response
    {
        $this->denyOwner($commentaire->getUser());
        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $commentaire->getQuestion()->getId()]);
            //mayarja3ch l page mta3 l commentaire yarja3 lel question li commentaire tab3 lih
        }

        return $this->render('commentaire/edit.html.twig', ['commentaire' => $commentaire, 'form' => $form]);
        //hethy ken l form mch valid yaffichi nfs lpage mta3 edit 
    }

    #[Route('/{id}', name: 'app_commentaire_delete', methods: ['POST'])]
    public function delete(Request $request, Commentaire $commentaire, EntityManagerInterface $em): Response
    {
        $this->denyOwner($commentaire->getUser());
        $questionId = $commentaire->getQuestion()?->getId();
        if ($this->isCsrfTokenValid('delete' . $commentaire->getId(), $request->request->get('_token'))) {
            $em->remove($commentaire); $em->flush();
        }
        return $this->redirectToRoute('app_question_show', ['id' => $questionId]);
    }

    private function denyOwner(?User $owner): void//ichouf li user l7alel lcmntr mta3ou wale snn interdit
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User || !$owner || $owner->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier ou supprimer que votre propre contenu.');
        }
    }
}
