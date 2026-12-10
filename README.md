# Projet exercice de cours Symfony CDA31-26-01
Ce repository contiendra les corrections des exercices du cours  
Ainsi que les sujets d'exercices dans un dossier `docs/TP_xxxx.md`  

# Usage de l'IA
Claude : a but éducatif, je demande des précisions, pose des questions.
L'archi/template de ce bloc question réponse est généré par claude depuis le sujet du TP, les réponses sont écrite par moi même.

# TP 8 — Mot de passe oublié avec Symfony Mailer et Messenger

# STEP 0 — Analyser l'existant

## QUESTION 1
**Qui construit le courriel ?**

### Réponse
Le service EmailService construit l'objet TemplatedEmail

## QUESTION 2
**Qui transmet le courriel ?**

### Réponse
`MailerInterface::send()`

## QUESTION 3
**Où est stockée la demande lorsque le transport est asynchrone ?**

### Réponse
Dans la table messenger_message de la bdd / dans la file d'attente du transport

## QUESTION 4
**Pourquoi un utilisateur non connecté doit-il accéder aux deux formulaires ?**

### Réponse
Si l'utilisateur veux reset son password parce qu'il l'a oublié, et qu'on lui demande de se connecter pour le faire, on risque de pas s'en servir beaucoup de cette méthode.
---

# STEP 1 — Préparer le bundle de réinitialisation

Pas de question dans cette étape.

---

# STEP 2 — Construire le formulaire de demande

Pas de question dans cette étape.

---

# STEP 3 — Enrichir le service de mail existant

## QUESTION 1
**Pourquoi transmettre une URL complète au template plutôt que lui transmettre l'entité `User` ou utiliser `path()` ?**

### Réponse
Path() gènere un chemin relatif qui n'aurait pas grand usage dans un mail.
Et on évite de transmettre des informations non necessaire, l'entité User comprend un password hashé par exemple, on ne transmet cela que ci c'est pertinent.
---

# STEP 4 — Préparer les routes de réinitialisation

Pas de question dans cette étape.

---

# STEP 5 — Orchestrer la demande de réinitialisation

## QUESTION 1 (7.3)
**Un échec de mise en file après persistance peut laisser un jeton actif sans courriel : quelle stratégie de reprise proposez-vous (suppression contrôlée de la demande ou outbox transactionnelle) ?**

### Réponse

---

# STEP 6 — Passer de sync à async

## QUESTION 1 (tableau de comparaison)
**Réponse HTTP : attend-elle le SMTP ? (Sync / Async)**

### Réponse
- Sync : Envois du mail instantanément. Le serveur répond aprés l'échange avec le SMTP. La page ne se charge qu'apres la réponse du SMTP
- Async : On dépose le message dans la file d'attente. Le serveur répond tout de suite sans attendre al réponse du SMTP. Le worker envera la réponse plus tard. Donc le HTTP n'attend pas le SMTP

## QUESTION 2 (tableau de comparaison)
**Un worker est-il nécessaire ? (Sync / Async)**

### Réponse
- Sync : non
- Async : Oui

## QUESTION 3 (tableau de comparaison)
**Où survient l'échec SMTP ? (Sync / Async)**

### Réponse
- Sync : l'erreur survient dans la requête HTTP au moment du send()
- Async : Dans le worker quand il essaye d'envoyer le mail.

## QUESTION 4 (tableau de comparaison)
**Le code d'`EmailService` doit-il être modifié ? (Sync / Async)**

### Réponse
- Sync :
- Async :

## QUESTION 5 (point de contrôle)
**Pourquoi aucun `MessageHandler` personnalisé n'est-il nécessaire pour l'envoi simple ?**

### Réponse

---

# STEP 7 — Créer le formulaire du nouveau mot de passe

Pas de question dans cette étape.

---

# STEP 8 — Valider le jeton et changer le mot de passe

Pas de question dans cette étape (point de contrôle à réaliser dans le TP).

---

# STEP 9 — Renforcer le testing

Pas de question dans cette étape (recette de validation à compléter dans le TP).

---

# LIVRABLES — Autoévaluation

## QUESTION 1
**Quelles sont les deux limites de votre implémentation ?**

### Réponse
