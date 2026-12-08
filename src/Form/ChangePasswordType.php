<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChangePasswordType extends AbstractType
{
	public function buildForm(FormBuilderInterface $builder, array $options): void
	{
		$builder->add('plainPassword', RepeatedType::class, [
			'type' => PasswordType::class,
			'required' => true,
			'first_options' => ['label' => 'Nouveau mot de passe'],
			'second_options' => ['label' => 'Confirmation'],
			'invalid_message' => 'Les mots de passe ne correspondent pas',
			'constraints' => [
				new NotBlank(),
				new Length(min: 8, max: 255),
			],
		]);
	}

	public function configureOptions(OptionsResolver $resolver): void
	{
		$resolver->setDefaults([
			'data_class' => null,
			'method' => 'POST',
			'csrf_protection' => true,
			'csrf_token_id' => 'admin_change_password',
		]);
	}
}
