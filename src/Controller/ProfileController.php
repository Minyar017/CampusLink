<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/profile')]
final class ProfileController extends AbstractController
{
    #[Route('', name: 'app_profile', methods: ['GET'])]
    public function me(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('profile/show.html.twig', ['user' => $user, 'isOwner' => true]);
    }

    #[Route('/{id<\d+>}', name: 'app_profile_show', methods: ['GET'])]
    //<\d+> ya3ni id lazm ykoun rakm w mouch string
    public function show(User $user): Response
    {
        $currentUser = $this->getUser();

        return $this->render('profile/show.html.twig', [
            'user' => $user,
            'isOwner' => $currentUser instanceof User && $currentUser->getId() === $user->getId(),
            //y9areb id user connecte mta3 id profile li ichouf fyh w === lazm kifkif f kolchay 7atta type
        ]);
    }

    #[Route('/edit', name: 'app_profile_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('photoFile')->getData();
            //tjib champ esmou photoFile mawjouf f profiletype w getdata f 7alet upload ta5oha 
            if ($file) {
                $filename = bin2hex(random_bytes(16)) . '.' . ($file->guessExtension() ?: 'bin');
                //bin2hex :y7awl binary data el hexadecimal ya3ni ijina filename random
                //random_bytes(16) : ta3ty 16 bytes random cryptographiquement 
                //. concatenation m3a extension jpg wala png ...
                //bin hya ken extension 3andha 9yma sta3malha snn sta3ml bin
                $file->move($this->getParameter('profiles_directory'), $filename);
                //parametre y7aded win n5abyw taswira w $filename houwa lsm jdyd li 3malneh 
                $user->setPhoto($filename);//n5abyw esm taswira f user 
            }

            $em->flush();//ytba3thou changements lel bd
            $this->addFlash('success', 'Profil mis à jour avec succès.');

            return $this->redirectToRoute('app_profile');
        }

        return $this->render('profile/edit.html.twig', ['user' => $user, 'form' => $form]);
    }
}
