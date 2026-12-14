<?php

namespace App\Controller;

use App\Entity\Favori;
use App\Entity\User;
use App\Repository\FavoriRepository;
use App\Repository\RessourceRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
//hethy tatla3 ken 7awlna na3mlou favorite m3awda wel bd 3andha unique constraint
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/favoris')]
class FavoriController extends AbstractController
{
    #[Route('/', name: 'app_favori_index', methods: ['GET'])]
    public function index(FavoriRepository $favoriRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        //ya3ni lazm l user 3andou role user w connecte bch ynjm ychouf les favoris mta3ou

        $user = $this->getUser();//jib el user el connecte f la7tha hethy

        $favoris = $favoriRepository->findBy(//tlawj 7asb conditions
            ['user' => $user],//ya3ni jibli favoris li user mta3ou katha
            ['dateAjout' => 'DESC']
        );

        return $this->render('favori/index.html.twig', [
            'favoris' => $favoris,
        ]);
    }

    #[Route('/ajouter/{id}', name: 'app_favori_add', methods: ['POST'])]
    public function add(
        int $id,
        Request $request,//bch ta9ra token mel form
        RessourceRepository $ressourceRepository,//bch tjib resource
        FavoriRepository $favoriRepository,//bch tchouf favorite mawjouda mn 9bal walle
        EntityManagerInterface $entityManager//lel persist wel flush
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();//tjib luser connecte 

        $ressource = $ressourceRepository->find($id);//tjib ressource

        if (!$ressource) {
            throw $this->createNotFoundException('Ressource introuvable.');
        }

        //hethy l securite
        if (!$this->isCsrfTokenValid(//y9aren  tokenl mtwa93 w token li ba3thou navigateur 
            'add_favori_' . $id,//expl add_favori_15
            $request->request->get('_token')//njibouh token li ba3thetou lform 
        )) {
            throw $this->createAccessDeniedException('Token invalide.');
            //snn token mch s7y7
        }

        //hethy check duplication
        $existant = $favoriRepository->findOneBy([
            'user' => $user,
            'ressource' => $ressource,
        ]);

        if ($existant) {
            $this->addFlash('warning', 'Cette ressource est déjà dans vos favoris.');
            //addFlash bch n3mlou message lel user w yb9a f session w yaffichi f page mta3 lhome
            return $this->redirectToRoute('app_home');
        }
        //ken mch mawjoud ta3ml favori jdida
        $favori = new Favori();
        $favori->setUser($user);//torbot favori bel user li connecte
        $favori->setRessource($ressource);//w b resource
        $favori->setDateAjout(new \DateTimeImmutable());//date de dajout

        try {
            $entityManager->persist($favori);
            $entityManager->flush();

            $this->addFlash('success', 'Ressource ajoutée à vos favoris.');

        } catch (UniqueConstraintViolationException $exception) {
            $entityManager->clear();
            //hethy ya3ni ya3ml reset lel entity manager chyarja3 nthyf w y3ml flush men jdid
            $this->addFlash('warning', 'Cette ressource est déjà dans vos favoris.');
        }

        return $this->redirectToRoute('app_home');
    }

    #[Route('/supprimer/{id}', name: 'app_favori_delete', methods: ['POST'])]
    public function delete(
        Favori $favori,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        if (!$user instanceof User || $favori->getUser()?->getId() !== $user->getId()) {
            //het luser mta3 lfavori heki wel id mta3ou w 9arenha m3a el current user
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid(
            'delete_favori_' . $favori->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Token invalide.');
        }

        $entityManager->remove($favori);//3ibara 9olna ll doctrine n7bou nfas5ou l entity hethy
        $entityManager->flush();//w hethy tabe9 el fe3l berrasmy w tab3eth les changements lel base de donnees

        $this->addFlash('success', 'Favori supprimé avec succès.');

        return $this->redirectToRoute('app_favori_index');
    }
}