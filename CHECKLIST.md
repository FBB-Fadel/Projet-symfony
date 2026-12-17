# MTL Basket — Checklist du projet

Appli de gestion de club de basket (sujet AP SIO2 « Gestion de club en ligne », adapté au basket).
Stack : Symfony 7.4 + Twig + Bootstrap + MySQL (WAMP).

Règle du jeu : **c'est moi qui tape le code**. Claude explique, relit et corrige.
Je coche `[x]` quand c'est fait **et** que je sais expliquer ce que j'ai fait.
Les items marqués ⭐ sont obligatoires pour la V1 (demandés par le sujet).

---

## Étape 0 — Mise en place
- [x] Installer PHP, Composer et Symfony CLI (`symfony check:requirements` OK)
- [x] Créer le projet : `symfony new . --webapp --version=7.4`
- [x] Configurer la BDD dans `.env.local` (MySQL de WAMP, base `mtlbasket`)
- [x] Lancer WAMP puis créer la base : `php bin/console doctrine:database:create`
- [x] Lancer le serveur : `symfony serve` et voir la page d'accueil Symfony
- [x] Créer le dépôt GitHub et faire le premier push (https://github.com/FBB-Fadel/Projet-symfony)
- [ ] Ajouter la licence GPL (fichier `LICENSE`)

> Notions : structure d'un projet Symfony (`src/`, `templates/`, `config/`), fichiers `.env`.

## Étape 1 — Utilisateurs et connexion ⭐
- [x] Créer l'entité `User` avec `make:user` (email, mot de passe, rôles)
- [x] Ajouter prénom et nom avec `make:entity User`
- [x] Première migration : `make:migration` puis `doctrine:migrations:migrate`
- [x] Page `/login` ⭐ (`make:security:form-login`) — générée
- [x] Page `/logout` ⭐
- [x] Créer un premier admin (hash via `security:hash-password` + INSERT dans phpMyAdmin)
- [x] Tester la connexion avec cet admin
- [x] Page de login au style EasyAdmin (`@EasyAdmin/page/login.html.twig`) + redirection vers `/admin`
- [x] Commenter `SecurityController.php` en français
- [x] Commenter `security.yaml` en français
- [x] Commit + push du login
- [x] Définir les 3 rôles : `ROLE_JOUEUR`, `ROLE_COACH`, `ROLE_ADMIN` (+ hiérarchie dans `security.yaml`)
- [x] Protéger les zones : `/admin` (admin), `/coach` (coach), `/joueur` (joueur) — testé : `/admin` déconnecté → redirigé vers `/login`
- [x] Commit + push de la protection
- [x] Passer les tables en InnoDB (config Doctrine + migration de conversion)
- [ ] Après connexion, envoyer chaque rôle vers son tableau de bord
- [ ] Fixtures : créer 1 admin, 1 coach et quelques joueurs de test

> Notions : entité, ORM Doctrine, migration, hachage de mot de passe, firewall, rôles, `access_control`.

## Étape 2 — Mise en page
- [x] Ajouter Bootstrap (`importmap:require bootstrap`) + gabarit `base.html.twig` + page d'accueil `/`
- [x] Barre de navigation qui change selon le rôle (`app.user`, `is_granted`)
- [ ] Un tableau de bord vide par rôle (admin / coach / joueur)
- [ ] Vérifier que c'est responsive (affichage mobile)

> Notions : héritage Twig (`extends`, `block`), `app.user`, `is_granted()`.

## Étape 3 — Interface admin (CRUD avec EasyAdmin) ⭐
- [x] Installer EasyAdmin (`composer require easycorp/easyadmin-bundle`) + `make:admin:dashboard` → `/admin`
- [x] Protéger `/admin` : réservé à `ROLE_ADMIN` (testé avec un coach → 403 Accès refusé)
- [x] CRUD des utilisateurs (`make:admin:crud` sur `User`) + hacher le mot de passe à la création (`plainPassword` + `persistEntity`/`updateEntity`)
- [x] Passer l'interface en français (`default_locale: fr`)
- [x] Entité `Team` (nom, catégorie U13/U15/…/Senior, coach en ManyToOne vers User) + migration (clé étrangère coach_id → user.id)
- [x] CRUD admin des équipes (`make:admin:crud Team`, liste des coachs filtrée)
- [x] Entité `Competition` (nom, saison, date, lieu, catégorie) + son CRUD admin
- [x] Relation joueur → équipe (`User.team` ManyToOne / `Team.players` OneToMany) + migration
- [x] Affecter un joueur à une équipe depuis l'admin (champ « Équipe ») — testé : Lucas Martin → U17 Garçons
- [x] Ajouter des contraintes de validation (`#[Assert\...]` + `#[UniqueEntity]` sur l'email) — User, Team, Competition

> Notions : relations ManyToOne et OneToMany, CrudController EasyAdmin (`configureFields()`), validation.

## Étape 4 — Interface coach ⭐
- [ ] Voir ses équipes et ses joueurs
- [ ] Entité `Entrainement` (date, équipe, thème) et sa gestion
- [ ] Faire l'appel : présences des joueurs à un entraînement
- [ ] Inscrire des joueurs à une compétition (relation ManyToMany ou entité `Inscription`)
- [ ] Entité `Competence` (ex. dribble, tir à 3 pts, défense)
- [ ] Entité `Objectif` (joueur, compétence, statut, commentaire du coach)
- [ ] Fixer des objectifs à un joueur ⭐
- [ ] Commenter et valider un objectif

> Notions : requêtes personnalisées dans les Repository, sécurité « ce coach ne voit que ses équipes ».

## Étape 5 — Interface joueur ⭐
- [ ] Page `/objectifs` : voir ses objectifs ⭐
- [ ] Page `/profil` : infos et performances
- [ ] Voir ses compétitions et ses présences

## Étape 6 — Performance et statistiques
- [ ] Saisir les résultats d'un joueur à une compétition
- [ ] Service `PerformanceCalculator` :
  - Engagement = compétitions réalisées / nb compétitions de la catégorie
  - Perf globale = perf compétition × engagement
- [ ] Graphiques avec Chart.js (JavaScript)

> Notions : service Symfony et injection de dépendances, un peu de JS.

## Étape 7 — Bonus
- [ ] Import JSON ou XML d'une liste de joueurs ou de compétitions
- [ ] Rapport PDF de la fiche joueur (Dompdf)
- [ ] Chiffrement de données sensibles (RGPD)
- [ ] Tests (PHPUnit)

---

## Journal (ce que j'ai appris)
- 
