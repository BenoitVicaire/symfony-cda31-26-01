<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Override;

class CategoryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Category::class;
    }

  
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('name'),
        ];
    }

	public function configureCrud(Crud $crud): Crud
	{
		return $crud
			->setEntityLabelInSingular('Catégorie')
			->setEntityLabelInPlural('Catégories')
			->setPageTitle(Crud::PAGE_INDEX, 'Liste des catégories')
			->setPageTitle(Crud::PAGE_NEW, 'Ajouter une catégorie')
			->setPageTitle(Crud::PAGE_EDIT, 'Modifier la catégories')
			->setPageTitle(Crud::PAGE_DETAIL, 'Détail de la catégorie')
			
			;
	}

	#[Override]
	public function configureActions(Actions $actions): Actions
	{
		$label = fn (string $text) => fn (Action $action) => $action->setLabel($text);

		return $actions
		->update(Crud::PAGE_INDEX, Action::NEW, $label('Ajouter une catégorie'))
		->update(Crud::PAGE_INDEX, Action::EDIT, $label('Modifier'))
		->update(Crud::PAGE_INDEX, Action::DELETE, $label('Supprimer'))
		->update(Crud::PAGE_INDEX, Action::BATCH_DELETE, $label('Supprimer la séléction'))
		->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, $label('Créer'))
		->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, $label('Créer et ajouter une autre'))
		->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, $label('Enregistrer'))
        ->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE, $label('Enregistrer et continuer'))
        ->update(Crud::PAGE_DETAIL, Action::EDIT, $label('Modifier'))
        ->update(Crud::PAGE_DETAIL, Action::INDEX, $label('Retour à la liste'))
        ->update(Crud::PAGE_DETAIL, Action::DELETE, $label('Supprimer'));
		;
	}
}
