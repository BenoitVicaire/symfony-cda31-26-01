<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Jeu de référence du TP "Tableau de bord statistique" (étape 8.1).
 * Valeurs 100 % déterministes : aucun Faker, pour pouvoir comparer le dashboard aux résultats attendus.
 *
 * Chargement : symfony console doctrine:fixtures:load --group=reference
 * (attention : la base est vidée avant le chargement).
 */
class ReferenceFixtures extends Fixture implements FixtureGroupInterface
{
    // Mot de passe commun aux 3 comptes de test (jeu de données local uniquement)
    private const PLAIN_PASSWORD = 'Reference123!';

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher,
    ) {
    }

    public static function getGroups(): array
    {
        return ['reference'];
    }

    public function load(ObjectManager $manager): void
    {
        // Catégories (Histoire reste volontairement vide)
        $scienceFiction = $this->createCategory($manager, 'Science-fiction');
        $aventure = $this->createCategory($manager, 'Aventure');
        $fantasy = $this->createCategory($manager, 'Fantasy');
        $this->createCategory($manager, 'Histoire');

        // Utilisateurs : U1 est administrateur, U2 et U3 sont de simples utilisateurs
        $u1 = $this->createUser($manager, 'u1@example.test', 'Ulysse', 'Un', ['ROLE_ADMIN']);
        $u2 = $this->createUser($manager, 'u2@example.test', 'Ursule', 'Deux', ['ROLE_USER']);
        $u3 = $this->createUser($manager, 'u3@example.test', 'Urbain', 'Trois', ['ROLE_USER']);

        // Livres : une réservation = une ligne de l'association Book.users
        $dune = $this->createBook($manager, 'Dune', 'Frank Herbert', [$scienceFiction, $aventure]);
        $dune->addUser($u1);
        $dune->addUser($u2);
        $dune->addUser($u3);

        $fondation = $this->createBook($manager, 'Fondation', 'Isaac Asimov', [$scienceFiction]);
        $fondation->addUser($u1);

        $this->createBook($manager, 'Le Hobbit', 'J. R. R. Tolkien', [$fantasy, $aventure]);
        $this->createBook($manager, '1984', 'George Orwell', [$scienceFiction]);

        $manager->flush();
    }

    private function createCategory(ObjectManager $manager, string $name): Category
    {
        $category = (new Category())->setName($name);
        $manager->persist($category);

        return $category;
    }

    /**
     * @param list<string> $roles
     */
    private function createUser(ObjectManager $manager, string $email, string $firstname, string $lastname, array $roles): User
    {
        $user = (new User())
            ->setEmail($email)
            ->setFirstname($firstname)
            ->setLastname($lastname)
            ->setRoles($roles);
        $user->setPassword($this->hasher->hashPassword($user, self::PLAIN_PASSWORD));
        $manager->persist($user);

        return $user;
    }

    /**
     * @param list<Category> $categories
     */
    private function createBook(ObjectManager $manager, string $title, string $author, array $categories): Book
    {
        $book = (new Book())
            ->setTitle($title)
            ->setResume('Livre du jeu de référence : '.$title)
            ->setPublishAt(new \DateTimeImmutable('2000-01-01'))
            ->setAuthor($author);

        foreach ($categories as $category) {
            $book->addCategory($category);
        }

        $manager->persist($book);

        return $book;
    }
}
