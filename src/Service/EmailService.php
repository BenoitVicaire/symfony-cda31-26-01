<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

class EmailService
{
	public function __construct(
		private readonly MailerInterface $mailer,
	) {}

	public function sendEmail(string $to, string $subject, string $template, array $context = []): bool
	{
		$email = (new TemplatedEmail())
			->from('hello@example.com')
			->to($to)
			->subject($subject)
			->htmlTemplate($template)
			->context($context);

		try {
			$this->mailer->send($email);
		} catch (TransportExceptionInterface) {
			return false;
		}

		return true;
	}

	public function sendRegistrationEmail(User $user): bool
	{
		return $this->sendEmail(
			$user->getEmail(),
			'Bienvenue sur Book Library',
			'email/registration.html.twig',
			['user' => $user],
		);
	}
}
