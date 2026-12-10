<?php

namespace App\Controller;

use App\Form\ForgotPasswordType;
use App\Form\ResetPasswordType;
use App\Service\PasswordResetService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;

class PasswordResetController extends AbstractController
{
	#[Route('/forgot-password', name: 'app_forgot_password', methods: ['GET', 'POST'])]
	public function request(Request $request, PasswordResetService $passwordResetService): Response
	{
		$form = $this->createForm(ForgotPasswordType::class);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$email = $form->getData()['email'];
			$passwordResetService->requestReset($email);

			return $this->redirectToRoute('app_forgot_password_sent');
		}

		return $this->render('security/forgot_password.html.twig', [
			'form' => $form->createView(),
		]);
	}

	#[Route('/forgot-password/sent', name: 'app_forgot_password_sent', methods: ['GET'])]
	public function sent(): Response
	{
		return $this->render('security/forgot_password_sent.html.twig');
	}

	private function secure(Response $response): Response
	{
		$response->headers->set('Referrer-Policy', 'no-referrer');
		$response->headers->set('Cache-Control', 'no-store');

		return $response;
	}

	#[Route('/reset-password/link/{token}', name: 'app_reset_password_link', methods: ['GET'])]
	public function link(string $token, Request $request): Response
	{
		$request->getSession()->set('password_reset_token', $token);
		return $this->secure($this->redirectToRoute('app_reset_password'));
	}

	#[Route('/reset-password', name: 'app_reset_password', methods: ['GET', 'POST'])]
	public function reset(Request $request, PasswordResetService $passwordResetService): Response
	{
		$session = $request->getSession();
		$token = $session->get('password_reset_token');

		try {
			if (!is_string($token) || $token === '') {
				return $this->redirectToRoute('app_forgot_password');
			}

			$passwordResetService->validateToken($token);

			$form = $this->createForm(ResetPasswordType::class);
			$form->handleRequest($request);

			if ($form->isSubmitted() && $form->isValid()) {
				$plainPassword = $form->getData()['plainPassword'];
				// TODO : appeler resetPassword() avec le jeton et le mot de passe.
				$passwordResetService->resetPassword($token, $plainPassword);
				// TODO : retirer password_reset_token de la session.
				$session->remove('password_reset_token');
				// TODO : rediriger vers app_login (sans connexion automatique).
				return $this->secure($this->redirectToRoute('app_login'));
			}

			return $this->secure($this->render('security/reset_password.html.twig', [
			'form' => $form->createView(),
			]));
		} catch (ResetPasswordExceptionInterface) {
			$session->remove('password_reset_token');
			// TODO : message générique « Lien invalide ou expiré » via flash si pris en charge.
			$this->addFlash('error', 'Le lien est invalide ou expiré');
			return $this->secure($this->redirectToRoute('app_forgot_password'));
		}
	}
}
