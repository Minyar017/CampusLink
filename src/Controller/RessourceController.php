<?php

namespace App\Controller;

use App\Entity\Ressource;
use App\Entity\User;
use App\Form\RessourceType;
use App\Repository\RessourceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/ressource')]
final class RessourceController extends AbstractController
{
    #[Route(name: 'app_ressource_index', methods: ['GET'])]
    public function index(RessourceRepository $repo): Response
    {
        return $this->render('ressource/index.html.twig', ['ressources' => $repo->findBy([], ['dateAjout' => 'DESC'])]);
    }

    #[Route('/new', name: 'app_ressource_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $ressource = new Ressource();
        $ressource->setUser($this->currentUser());
        $form = $this->createForm(RessourceType::class, $ressource);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('fichier')->getData();
            if (!$file) {
                $this->addFlash('warning', 'Veuillez sélectionner un fichier.');
            } else {
                $filename = bin2hex(random_bytes(16)) . '.' . ($file->guessExtension() ?: 'bin');
                $file->move($this->getParameter('ressources_directory'), $filename);
                $ressource->setFichier($filename);
                $em->persist($ressource); $em->flush();
                return $this->redirectToRoute('app_ressource_show', ['id' => $ressource->getId()]);
            }
        }

        return $this->render('ressource/new.html.twig', ['ressource' => $ressource, 'form' => $form]);
    }

    #[Route('/{id}', name: 'app_ressource_show', methods: ['GET'])]
    public function show(Ressource $ressource): Response
    {
        return $this->render('ressource/show.html.twig', ['ressource' => $ressource]);
    }

    #[Route('/{id}/edit', name: 'app_ressource_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Ressource $ressource, EntityManagerInterface $em): Response
    {
        $this->denyOwner($ressource->getUser());
        $oldFile = $ressource->getFichier();
        $form = $this->createForm(RessourceType::class, $ressource);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('fichier')->getData();
            if ($file) {
                $filename = bin2hex(random_bytes(16)) . '.' . ($file->guessExtension() ?: 'bin');
                $file->move($this->getParameter('ressources_directory'), $filename);
                $ressource->setFichier($filename);
            } else {
                $ressource->setFichier($oldFile);
            }
            $em->flush();
            return $this->redirectToRoute('app_ressource_show', ['id' => $ressource->getId()]);
        }

        return $this->render('ressource/edit.html.twig', ['ressource' => $ressource, 'form' => $form]);
    }

    #[Route('/{id}', name: 'app_ressource_delete', methods: ['POST'])]
    public function delete(Request $request, Ressource $ressource, EntityManagerInterface $em): Response
    {
        $this->denyOwner($ressource->getUser());
        if ($this->isCsrfTokenValid('delete' . $ressource->getId(), $request->request->get('_token'))) {
            $em->remove($ressource); $em->flush();
        }
        return $this->redirectToRoute('app_ressource_index');
    }

    private function currentUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) throw $this->createAccessDeniedException();
        return $user;
    }

    private function denyOwner(?User $owner): void
    {
        $user = $this->currentUser();
        if (!$owner || $owner->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez modifier ou supprimer que votre propre contenu.');
        }
    }
}
