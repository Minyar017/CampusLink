<?php

namespace App\Controller;

use App\Entity\Categorie;

use App\Form\CategorieType;
use App\Repository\CategorieRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/categorie')]
final class CategorieController extends AbstractController
{
    #[Route(name: 'app_categorie_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): Response
    {
        return $this->render('categorie/index.html.twig', [
            'categories' => $categorieRepository->findAll(),
        //nb3thou les donnees lel twig file index.html.twig ta7t esm variable categories bch njm nsta3ml 3liha loop w n'affichi les categories
            //findAll tjib les categories lkol  men la base de donnees kima select * from categorie
        
            ]);
    }


    //lnna creation de nv categorie
    #[Route('/new', name: 'app_categorie_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $categorie = new Categorie();//instance men l'objet categorie
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);
        

        if ($form->isSubmitted() && $form->isValid()) {
            //lazm zouz true ||ken l user b3ath l form || ken les donnees valides
            $entityManager->persist($categorie);//preparer pour la persistance
            //persist just bch n3lm doctrine bel objet li n7b nsajlou lel base de donnees
            $entityManager->flush();//w hethy tabe9 el fe3l berrasmy w tab3eth les changements lel base de donnees

            return $this->redirectToRoute('app_categorie_index', [], Response::HTTP_SEE_OTHER);
            //sta3ml http status 303 bch tt3ada mn post el get matsirch duplicate submission
        }

        return $this->render('categorie/new.html.twig', [
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_categorie_show', methods: ['GET'])]
    public function show(Categorie $categorie): Response
    {
        return $this->render('categorie/show.html.twig', [
            'categorie' => $categorie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_categorie_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            //w blech persist 5tr categorie deja exist fel base de donnees w 3andha id just nbadel w ba3d flush bch ysajel les modifications men l'objet categorie lel base de donnees
            //flush bch ysajel les modifications men l'objet categorie lel base de donnees
            // Redirect to the index page after successful edit
            return $this->redirectToRoute('app_categorie_index', [], Response::HTTP_SEE_OTHER);
            //http see other bch y3ayet lel route index mta3 categorie
        }

        return $this->render('categorie/edit.html.twig', [
            //render lnna hna bch n'affichi formulaire mta3 edit
            'categorie' => $categorie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_categorie_delete', methods: ['POST'])]
    public function delete(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$categorie->getId(), $request->getPayload()->getString('_token'))) {
        //protection men les attaques CSRF bch n3rfou ken l user b3ath l form wla la
        //get id bch ya3ml delete lel categorie li 3andha id mta3ha heki
        //getplayload bch njibou les donnees li b3athhom l user men l form paccedi lel doneesli tba3thou f corp requete
            $entityManager->remove($categorie);//marquer l'objet categorie pour suppression
            $entityManager->flush();//w hethy tabe9 el fe3l berrasmy w tab3eth les changements lel base de donnees

        }

        return $this->redirectToRoute('app_categorie_index', [], Response::HTTP_SEE_OTHER);
    }
}
