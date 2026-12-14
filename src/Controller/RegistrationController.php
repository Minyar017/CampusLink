<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\EmailVerifier;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;

class RegistrationController extends AbstractController
{
    public function __construct(
        private EmailVerifier $emailVerifier
    ) {
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,//el request http
        UserPasswordHasherInterface $userPasswordHasher,//bch ya3ml hash lel mdp
        EntityManagerInterface $entityManager//bch yt3aml m3a el bd
    ): Response {

        $user = new User();

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $plainPassword = $form->get('plainPassword')->getData();

            $user->setEmail(strtolower(trim($user->getEmail())));

            $user->setPassword(
                $userPasswordHasher->hashPassword($user, $plainPassword)
            );

            $user->setDateInscription(new \DateTimeImmutable());

            try {
                $entityManager->persist($user);
                $entityManager->flush();

            } catch (UniqueConstraintViolationException $exception) {

                $entityManager->clear();

                $this->addFlash(
                    'verify_email_error',
                    'Cette adresse email est déjà utilisée. Veuillez vous connecter.'
                );

                return $this->redirectToRoute('app_register');
            }

            // Envoyer un seul email de confirmation
            $this->emailVerifier->sendEmailConfirmation(
                'app_verify_email',
                $user,
                (new TemplatedEmail())
                    ->from(new Address('noreply@campuslink.local', 'CampusLink'))
                    ->to((string) $user->getEmail())
                    ->subject('Confirmation de votre adresse email - CampusLink')
                    ->htmlTemplate('registration/confirmation_email.html.twig')
            );

            $this->addFlash(
                'success',
                'Votre compte a été créé. Un email de confirmation a été envoyé.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    #[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        try {
           
            $user = $this->getUser();

            if (!$user instanceof User) {
                throw new \LogicException('Utilisateur introuvable.');
            }

            $this->emailVerifier->handleEmailConfirmation($request, $user);

        } catch (VerifyEmailExceptionInterface $exception) {

            $this->addFlash(
                'verify_email_error',
                $exception->getReason()
            );

            return $this->redirectToRoute('app_register');
        }

        $this->addFlash(
            'success',
            'Votre adresse email a été vérifiée avec succès.'
        );

        return $this->redirectToRoute('app_home');
    }
}
