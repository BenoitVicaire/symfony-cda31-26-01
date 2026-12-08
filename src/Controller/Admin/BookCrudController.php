<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class BookCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Book::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title'),
            TextareaField::new('resume'),
            TextField::new('author'),
            DateTimeField::new('publishAt')->renderAsNativeWidget(true)->hideOnIndex(),
            ImageField::new('cover')->setBasePath('uploads/images/')->setUploadDir('public/uploads/images/')->hideOnIndex(),
            AssociationField::new('categories')->hideOnIndex(),
            AssociationField::new('users')->hideOnIndex()
        ];
    }

	public function configureCrud(Crud $crud): Crud
	{
		return $crud
			->setEntityLabelInSingular('Livre')
			->setEntityLabelInPlural('Livres')
			->setPageTitle(Crud::PAGE_INDEX, 'Liste des livres')
			->setPageTitle(Crud::PAGE_NEW, 'Ajouter un livre')
			->setPageTitle(Crud::PAGE_EDIT, 'Modifier un livre')
			->setPageTitle(Crud::PAGE_DETAIL, 'Détail d\'un livre')
			
			;
	}

	public function configureActions(Actions $actions): Actions
	{
		$label = fn (string $text) => fn (Action $action) => $action->setLabel($text);

		return $actions
		->update(Crud::PAGE_INDEX, Action::NEW, $label('Ajouter un livre'))
		->update(Crud::PAGE_INDEX, Action::EDIT, $label('Modifier'))
		->update(Crud::PAGE_INDEX, Action::DELETE, $label('Supprimer'))
		->update(Crud::PAGE_INDEX, Action::BATCH_DELETE, $label('Supprimer la séléction'))
		->update(Crud::PAGE_NEW, Action::SAVE_AND_RETURN, $label('Créer'))
		->update(Crud::PAGE_NEW, Action::SAVE_AND_ADD_ANOTHER, $label('Créer et ajouter un autre'))
		->update(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN, $label('Enregistrer'))
        ->update(Crud::PAGE_EDIT, Action::SAVE_AND_CONTINUE, $label('Enregistrer et continuer'))
        ->update(Crud::PAGE_DETAIL, Action::EDIT, $label('Modifier'))
        ->update(Crud::PAGE_DETAIL, Action::INDEX, $label('Retour à la liste'))
        ->update(Crud::PAGE_DETAIL, Action::DELETE, $label('Supprimer'));
		;
	}
	
   
}
