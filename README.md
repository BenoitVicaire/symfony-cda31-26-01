## Questions
**Pourquoi le champ password n'apparaît-il pas dans le formulaire d'édition ?**

### Réponse
A cause de la méthode OnlyWhenCreating() sur le champs password dans le configureFIelds de UserCrudController.


## Questions
**La contrainte Length appliquée à l'attribut qui contient un hash garantit-elle la longueur du mot de passe saisi ?**

### Réponse
Non, elle garantie la taille maximale du hash, pas la taille minimale ni maximalle du password en lui même.

## Questions
**Quelle est la différence entre linkToCrudAction() et linkToRoute() ?**

### Réponse
`linkToCrudAction()` permet de lier l'action à une méthode du même controleur qu'on accède par son nom.
`linkToRoute()` le fait pour une méthode d'un controlleur qu'on accede par sa route. 

## Questions
**Qui génère la route ?**

### Réponse
EasyAdmin avec AdminRouteGenerator

## Questions
**Quel est le rôle de MapEntity ?**

### Réponse
MapEntity permet d'utiliser'un parametre de l'url et de récupéré l'entité qui possède cette identifiant en BDD.
J'utilise AdminContext dans mon cas mais ca fait sensiblement la même chose

## Questions
**Pourquoi utiliser le layout du bundle plutôt que base.html.twig ? Quel est l'intérêt de conserver le contexte EasyAdmin ?**

### Réponse
Pour conserver le thème et la mise en page du panel admin

## Questions
**Pourquoi ne pas utiliser md5() ou sha256() ?**

### Réponse
`md5()` et `sha256()` sont des méthode de hachage relativement rapide, qui ne font pas de 'salage' : donc 2 password identique donnent le même hash. Si un attaquant éventuel accède à la DB il peux tester beaucoup de mot de passe à la seconde.
TLDR: c'est une sécurité trop faible.
Le hasher de symfony est plus robuste, il intègre du sallage, et est plus 'lent'. 

## Questions
**Pourquoi `persist()` n'est-il pas nécessaire pour une entité déjà managée ?**

### Réponse
Persist n'est utile que pour faire suivre par Doctrine un nouvel objet, User provient de la base donc il est déjà suivi. `flush()` suffit à enregister ses modifications

## Questions
**Quel serait l'intérêt de réutiliser ce service depuis une commande Symfony ?**

### Réponse
Centraliser la logique, DRY : don't repeat yourself.
On pourrait se service de cette methode sans passer par une interface graphique : pannel admin/formulaire etc.
Inconvenient : actuellement la logique de verification de la taille du password est dans le controlleur pas le service, donc ou pourrait saisir un password non conforme à nos règles.

## Question

**Quel problème le pattern Post/Redirect/Get permet-il d'éviter lorsque
l'utilisateur actualise la page après une modification réussie ?**

### Réponse

Cela permet d'éviter de re soumettre le formulaire apres rechargement de la page.
Une fois le `POST` fait, on redirige vers une page chargée en `GET`

## Recette fonctionnelle et sécurité

| Test | Résultat attendu | OK / KO |
| --- | --- | :---: |
| Ouverture depuis la liste | Page personnalisée et compte correct | OK |
| Navigation Annuler | Retour à la liste sans modification | OK |
| GET direct sur la page | Aucun changement de mot de passe | OK |
| Soumission vide | Erreur de validation, aucune modification | OK |
| Confirmation différente | Erreur, aucune modification | OK |
| Mot de passe trop court | Erreur, aucune modification | OK |
| Jeton CSRF absent ou altéré | Soumission rejetée, aucune modification | OK |
| Soumission valide | Redirection et message de succès | OK |
| Connexion du compte cible avec le nouveau mot de passe | Connexion réussie | OK |
| Connexion du compte cible avec l'ancien mot de passe | Connexion refusée | OK |
| Vérification du compte témoin et des autres attributs | Aucune modification inattendue | OK |
| Accès GET direct avec `ROLE_USER` | Accès refusé (403) | OK |
| Tentative POST directe avec `ROLE_USER` | Accès refusé, aucune modification | OK |
| Accès sans authentification | Redirection vers la connexion, aucune modification | OK |
| Identifiant inexistant (admin connecté) | 404 | OK |
| Création et édition standard d'un utilisateur | Fonctionnement initial conservé | OK |