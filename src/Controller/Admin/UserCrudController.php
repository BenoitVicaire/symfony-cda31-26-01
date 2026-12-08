<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Override;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Form\ChangePasswordType;
use App\Security\Voter\ChangePasswordVoter;
use App\Service\UserService;

#[IsGranted('ROLE_ADMIN')]
class UserCrudController extends AbstractCrudController
{
	public function __construct(
		private readonly UserService $userService,
	){
	}
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

	public function configureAssets(Assets $assets): Assets
	{
		return $assets
			->addJsFile(Asset::fromEasyAdminAssetPackage('field-image.js'))
			->addJsFile(Asset::fromEasyAdminAssetPackage('field-file-upload.js'));
	}
    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('firstname'),
            TextField::new('lastname'),
            EmailField::new('email'),
            TextField::new('password')
                ->setFormType(RepeatedType::class)
                ->setFormTypeOptions(
                    [
                        'type' => PasswordType::class,
                        'first_options' => [
                            'label' => 'Password',
                            'hash_property_path' => 'password',
                        ],
                        'second_options' => ['label' => 'Confirm'],
                        'mapped' => false,
                    ]
                )
                ->onlyWhenCreating(),
			
            AssociationField::new('profilIcon')
				->renderAsEmbeddedForm(ProfilIconCrudController::class),
        ];
    }

	public function configureCrud(Crud $crud): Crud
	{
		return $crud
			->setEntityLabelInSingular('Utilisateur')
			->setEntityLabelInPlural('Utilisateurs')
			->setPageTitle(Crud::PAGE_INDEX, 'Liste des utilisateurs')
			->setPageTitle(Crud::PAGE_NEW, 'Ajouter un utilisateur')
			->setPageTitle(Crud::PAGE_EDIT, 'Modifier un utilisateur')
			->setPageTitle(Crud::PAGE_DETAIL, 'Détail d\'un utilisateur')
			
			;
	}

	#[Override]
	public function configureActions(Actions $actions): Actions
	{
		$label = fn (string $text) => fn (Action $action) => $action->setLabel($text);
		$changePassword = Action::new('changePassword', 'Modifier le mot de passe', 'fa fa-key')->linkToCrudAction('changePassword');

		return $actions
		->update(Crud::PAGE_INDEX, Action::NEW, $label('Ajouter un utilisateur'))
		->update(Crud::PAGE_INDEX, Action::EDIT, $label('Modifier'))
		->update(Crud::PAGE_INDEX, Action::DELETE, $label('Supprimer'))
		->update(Crud::PAGE_INDEX, Action::BATCH_DELETE, $label('Supprimer la séléction'))
		->add(Crud::PAGE_INDEX, $changePassword)
		->setPermission('changePassword',ChangePasswordVoter::CHANGE_PASSWORD)
		->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, $label('Créer'))
		->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, $label('Créer et ajouter une autre'))
		->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, $label('Enregistrer'))
        ->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE, $label('Enregistrer et continuer'))
        ->update(Crud::PAGE_DETAIL, Action::EDIT, $label('Modifier'))
		->add(Crud::PAGE_EDIT, $changePassword)
        ->update(Crud::PAGE_DETAIL, Action::INDEX, $label('Retour à la liste'))
        ->update(Crud::PAGE_DETAIL, Action::DELETE, $label('Supprimer'))
		;
	}

	#[AdminRoute(
		path: '/{entityId}/change-password', 
		name: 'change_password',
		options:['methods' => ['GET', 'POST']]
	)]
	public function changePassword(
		AdminContext $context,
		Request $request,
		AdminUrlGenerator $urlGenerator, 
	): Response{
		$user = $context->getEntity()->getInstance();

		$this->denyAccessUnlessGranted(ChangePasswordVoter::CHANGE_PASSWORD, $user);

		$form = $this->createForm(ChangePasswordType::class);

		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()){
			$this->userService->changePassword($user, $form->get('plainPassword')->getData());

			$this->addFlash('success', 'Mot de passe modifié');

			return $this->redirect(
				$urlGenerator
					->setController(self::class)
					->setAction(Action::INDEX)
					->generateUrl()
			);
		}


		return $this->render('admin/change_password.html.twig', [
			'form' => $form->createView(), 
			'user' => $user
		]);
	}
   
}
