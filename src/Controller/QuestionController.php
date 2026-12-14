<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Question;
use App\Entity\Reponse;
use App\Entity\User;
use App\Form\CommentaireType;
use App\Form\QuestionType;
use App\Form\ReponseType;
use App\Repository\QuestionRepository;
//use App\Repository\ReponseRepository;
use Doctrine\ORM\EntityManagerInterface;//pour persisit  w flush w remove
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/question')]
final class QuestionController extends AbstractController
{
    #[Route(name: 'app_question_index', methods: ['GET'])]
    public function index(QuestionRepository $questionRepository): Response
    {//fun index pour afficher tous les questions
        return $this->render('question/index.html.twig', [
            'questions' => $questionRepository->findBy([], ['datePublication' => 'DESC']),
        //findby ta3ml recherche fi database order by date-publiation desc
            ]);
    }

    #[Route('/new', name: 'app_question_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $question = new Question();
        $question->setUser($this->currentUser());

        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);//ya0ra data li jaya mel http request

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($question);
            $entityManager->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $question->getId()]);
        }

        return $this->render('question/new.html.twig', ['question' => $question, 'form' => $form]);
    }

    #[Route('/{id}', name: 'app_question_show', methods: ['GET'])]
    public function show(Question $question): Response
    {
        return $this->render('question/show.html.twig', ['question' => $question]);
    }

    //fun bch tzid reponse
    #[Route('/{id}/reponse/new', name: 'app_question_reponse_new', methods: ['GET', 'POST'])]
    public function addReponse(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $reponse = new Reponse();
        $reponse->setQuestion($question);
        $reponse->setUser($this->currentUser());

        $form = $this->createForm(ReponseType::class, $reponse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($reponse);
            $entityManager->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $question->getId()]);
        }

        return $this->render('question/reponse.html.twig', [
            'question' => $question, 'reponse' => $reponse, 'form' => $form,
        ]);
    }

    #[Route('/{id}/commentaire/new', name: 'app_question_commentaire_new', methods: ['GET', 'POST'])]
    public function addCommentaire(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $commentaire = new Commentaire();
        $commentaire->setQuestion($question);
        $commentaire->setUser($this->currentUser());

        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($commentaire);
            $entityManager->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $question->getId()]);
        }

        return $this->render('question/commentaire.html.twig', [
            'question' => $question, 'commentaire' => $commentaire, 'form' => $form,
        ]);
    }

    //pour modifier question
    #[Route('/{id}/edit', name: 'app_question_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyOwner($question->getUser());//ownership check tjib owner mta3 sou2el w tab3thou lel helper
        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $question->getId()]);
        }

        return $this->render('question/edit.html.twig', ['question' => $question, 'form' => $form]);
    }
//pour supp question
    #[Route('/{id}', name: 'app_question_delete', methods: ['POST'])]
    public function delete(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyOwner($question->getUser());
        if ($this->isCsrfTokenValid('delete' . $question->getId(), $request->request->get('_token'))) {
            //tt2akd ken token li je melfirm s7y7
            $entityManager->remove($question);
            $entityManager->flush();
        }
        return $this->redirectToRoute('app_question_index');
    }

    //modifier reponse
    #[Route('/reponse/{id}/edit', name: 'app_reponse_edit', methods: ['GET', 'POST'])]
    public function editReponse(Request $request, Reponse $reponse, EntityManagerInterface $entityManager): Response
    {
        $this->denyOwner($reponse->getUser());
        $form = $this->createForm(ReponseType::class, $reponse);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_question_show', ['id' => $reponse->getQuestion()->getId()]);
        }
        return $this->render('question/reponse_edit.html.twig', ['reponse' => $reponse, 'form' => $form]);
    }

    #[Route('/reponse/{id}/delete', name: 'app_reponse_delete', methods: ['POST'])]
    public function deleteReponse(Request $request, Reponse $reponse, EntityManagerInterface $entityManager): Response
    {
        $this->denyOwner($reponse->getUser());
        $questionId = $reponse->getQuestion()?->getId();
        if ($this->isCsrfTokenValid('delete_reponse_' . $reponse->getId(), $request->request->get('_token'))) {
            $entityManager->remove($reponse);
            $entityManager->flush();
        }
        return $this->redirectToRoute('app_question_show', ['id' => $questionId]);
    }

    private function currentUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('Vous devez être connecté.');
        }
        return $user;
    }

    private function denyOwner(?User $owner): void//?user ya3ni user ou null
    {//hethy 5tr inajm luser y7ot url yadawian ywali ina7yh 
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->currentUser();//tjib user connecte
        if (!$owner || $owner->getId() !== $user->getId()) {
            //si famech owner ou id owner diff de id current user
            throw $this->createAccessDeniedException('Vous ne pouvez modifier ou supprimer que votre propre contenu.');
        }
    }
}
