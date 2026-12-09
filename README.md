# Usage de l'IA
Claude : a but éducatif, je demande des précisions, pose des questions.
L'archi/template de ce bloc question réponse est généré par claude depuis le sujet du TP, les réponses sont écrite par moi même.

# STEP 1 — Analyser le besoin et les relations

## QUESTION 1
**Un livre réservé par trois utilisateurs représente combien de livres réservés ? Combien de réservations ?**

### Réponse
Un livre réservé, 3 réservations.

## QUESTION 2
**La somme des livres par catégorie doit-elle être égale au total des livres ? Pourquoi ?**

### Réponse
Non, les livres peuvent avoir plusieurs catégories, donc la sommes totales des livre par cat peut être supérieur au total des livres.

## QUESTION 3
**Que doit afficher le taux de réservation si aucun livre n'existe ?**

### Réponse

Tx de réservation = (nb de book réservés / nb de livres existants) * 100
S'il n'existe aucun livre, aucun ne peut être réservé, division par 0 impossible. Par convention on set le résultat à 0.0 parce que reservationRate est un float et attend donc un nombre à virgule.
---

# STEP 2 — Mettre en place la page EasyAdmin

Pas de question dans cette étape.

---

# STEP 3 — Construire les requêtes d'agrégation

## QUESTION 1 (5.1)
**Recherchez le rôle de `getSingleScalarResult()` et expliquez pourquoi le cast en `int` est utilisé.**

### Réponse
getSingleScalarResult() permet d'obtenir une valeur unique exploitable plutot qu'un objet/tableau.
Le cast en int garantit que ce resultat sera un int, qui pourra etre exploité par nos futures méthodes, car la BDD pourrait renvoyer le resultat en string.

## QUESTION 2 (5.2)
**Pourquoi `COUNT(DISTINCT u.id)` ne serait-il pas le bon calcul du nombre de réservations ?**

### Réponse
Un user peux reserver plusieurs livres differents, avec distinct il ne compterais que pour un, ce qui fausserais le resultat.

## QUESTION 3 (5.2)
**Pourquoi un `INNER JOIN` exclut-il les livres sans utilisateur associé ?**

### Réponse
INNER JOIN permet de ne selectionner que les books qui ont association avec des users. Donc si il n'y à pas d'utilisateur associé => le book est exclu du select.

## QUESTION 4 (point de contrôle)
**Quelle est la différence entre les résultats de `getSingleScalarResult()` et `getScalarResult()` ?**

### Réponse
GetScalar() permet de récuperer le resultat de la requette sans charger les objet => gain de performances.
getSingleScalar() ne renvois qu'une seule valeur. Si la DB renvois plus de ligne il lève une exception'
---

# STEP 4 — Organiser la récupération des données

Pas de question dans cette étape.

---

# STEP 5 — Restituer les statistiques dans Twig

Pas de question dans cette étape.

---

# STEP 6 — Vérifier l'exactitude et la sécurité

Pas de question dans cette étape (grille de recette à compléter dans le TP).

---

# STEP 7 — Audit des performances et numérique responsable

## QUESTION 1
**Le nombre de requêtes a-t-il changé pour ce comptage ? Pourquoi le nombre de requêtes ne suffit-il pas à évaluer une optimisation ?**

### Réponse

## QUESTION 2
**Quel volume de données est transféré entre le SGBD et PHP dans chaque cas ? Quels traitements PHP sont évités ?**

### Réponse

## QUESTION 3
**Pourquoi le temps SQL mesuré peut-il être proche alors que le coût d'hydratation est différent ?**

### Réponse

## QUESTION 4
**Les résultats de vos mesures sont-ils significatifs ? Quelles limites (volume, cache, bruit des mesures, autres traitements de la page) identifiez-vous ?**

### Réponse
