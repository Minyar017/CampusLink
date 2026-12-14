<?php

namespace App\Controller;

use App\Entity\Annonce;
use App\Entity\User;
use App\Form\AnnonceType;

use App\Repository\AnnonceRepository;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Routing\Attribute\Route;

#[Route('/annonce')]
final class AnnonceController extends AbstractController
{
    #[Route(name: 'app_annonce_index', methods: ['GET'])]
    public function index(AnnonceRepository $repo): Response
    {
        return $this->render('annonce/index.html.twig',
         ['annonces' => $repo->findBy([], ['datePublication' => 'DESC'])]);
    }
    //render ya3ni ya5ou template twig w ya3teha les donnees w genere une reponse HTTP
//findBy recherche plusieurs annonces 
//[] ya3ni ma3andich filtre donc kolchy  ba3d 3anna cle ,valeur

//tawa l creation dannonce
    #[Route('/new', name: 'app_annonce_new', methods: ['GET', 'POST'])]
//post traiter formulaire w  get pour afficher le formulaire
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        //lazm l user connecte snn maynajmch yzid 
        $this->denyAccessUnlessGranted('ROLE_USER');//w lazm 3andou role user
        $annonce = new Annonce();//hethy obj de type annonce vide
        $annonce->setUser($this->currentUser());//lnna rbatneha l annonce bel user li 3aml login
        $form = $this->createForm(AnnonceType::class, $annonce);//hna 3mlna formulaire m3a l obj annonce mn AnnonceType,
        // w akl ::class 3ibara 3tyna class name kamel App\Form\AnnonceType
        $form->handleRequest($request);//hna 3mlna traitement l formulaire 3ibara 9olna :
            // Form, regarde la requête HTTP et récupère les données envoyées par user
        if ($form->isSubmitted() && $form->isValid()) {//hna 3mlna condition 9olna : Form, si formulaire est soumis w valid
            $em->persist($annonce); $em->flush();//hna 3mlna persist li hya t7ather lentite lel persistance  l obj annonce 
            //w flush  li hya applique les changements lel base tappliqui l insert 
            return $this->redirectToRoute('app_annonce_show', ['id' => $annonce->getId()]);
            //hna redirect l page li fih l annonce li 3mlna creation w k user ya3ml refresh matsirech duplication
        }
        return $this->render('annonce/new.html.twig', ['annonce' => $annonce, 'form' => $form]);
    }//ken l form mahich valid nrj3ou lnfs lpage 

    //hna l user ychouf l annonce li 3mlha creation w ychouf details mta3ha
    #[Route('/{id}', name: 'app_annonce_show', methods: ['GET'])]
    public function show(Annonce $annonce): Response
    {
        return $this->render('annonce/show.html.twig', ['annonce' => $annonce]);
    }
//hna l user  y3ml edit
    #[Route('/{id}/edit', name: 'app_annonce_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Annonce $annonce, EntityManagerInterface $em): Response
    {//ama 9bal ma y3ml edit l user lazm ykoun houwa li 3ml creation mta3 l annonce
        $this->denyOwner($annonce->getUser());
    //denyOwner() hya fonction li 3mlnaha ta7t li tchecki ken l user li 3ml login houwa li 3ml creation mta3 l annonce
        $form = $this->createForm(AnnonceType::class, $annonce);
        //createForm() hya fonction li tcreate formulaire m3a l obj annonce mn AnnonceType,
        // w akl ::class 3ibara 3tyna class name kamel App\Form\AnnonceType
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();//lnna 3malna ken update donc ma3andich besoin l persist
            return $this->redirectToRoute('app_annonce_show', ['id' => $annonce->getId()]);
        }
        return $this->render('annonce/edit.html.twig', ['annonce' => $annonce, 'form' => $form]);
    }

    #[Route('/{id}', name: 'app_annonce_delete', methods: ['POST'])]
    //hna l user y3ml delete
    //post 5trha action qui modifie l etat de la base
    public function delete(Request $request, Annonce $annonce, EntityManagerInterface $em): Response
    {
        $this->denyOwner($annonce->getUser());
        //t3awd tthabet mel owner 7atta ken lurl 3malha bidou maynajmch ybadel chay
        if ($this->isCsrfTokenValid('delete' . $annonce->getId(), $request->request->get('_token'))) {//_token hya token li 3mlnaha f formulaire mta3 delete
            //CSRF ta7mi les action sensible kif delete mel requests malveillantes 
            $em->remove($annonce);//remove hya t9oul l doctrine cette entite doit etre supp
             $em->flush();//hna flush lnna tappliqui reellement suppression fel base
        }
        return $this->redirectToRoute('app_annonce_index');
    }

//Les methodes 
//hna l user li 3aml login
//w private 5tr ken f AnnonceController nsta3mlouhom
    private function currentUser(): User
    {
        $user = $this->getUser();//getUser tjibluser lauthentifie mel session
        if (!$user instanceof User) throw $this->createAccessDeniedException();
        //verifie si el user li je houwa de type User sinon throw exception pour refuser l acces
        return $user;//ken kolchay s7y7 yarje3 iraja3 l user
    }

    
    private function denyOwner(?User $owner): void
    //?User ya3ni user ou null, 5tr ken l annonce ma3andhach user (null) w ken l user li 3aml login houwa li 3ml creation mta3 l annonce
    //w void 5tr methode ma3andhach return value
    {
        $user = $this->currentUser();//dima njibou user connecte
        if (!$owner || $owner->getId() !== $user->getId()) {
            //3anna deux cas yamn3ou laccess 
            //ya mafamech owner wala l id mta3 l owner mo5talef 3la l id mta3 l user li 3aml login

            throw $this->createAccessDeniedException('Vous ne pouvez modifier ou supprimer que votre propre contenu.');
            //ken s7y7 raw ya3ni Access denied
        }
    }
}
