# 🍃 SelecTri

**SelecTri** est une application web pédagogique de tri sélectif et de sensibilisation au recyclage, centrée sur la métropole de **Toulouse**. Le projet est développé dans le cadre du **Titre Professionnel Développeur Web et Web Mobile (Bac+2)**, en tant que projet fil rouge évalué lors d'une série d'oraux.

Contrairement aux portails institutionnels souvent froids et peu engageants, SelecTri mise sur une **UX chaleureuse et gamifiée** pour rendre le tri des déchets accessible et motivant, guidée par sa mascotte **Leafi**.

---

## 📊 État d'avancement

| Phase | Contenu | Statut |
|---|---|---|
| Cadrage & conception | Cahier des charges, diagramme UML *Use Case*, MCD/MLD, wireframes & maquettes | ✅ Fait |
| Développement front | Charte graphique, page d'accueil, recherche, fiche produit, responsive mobile first | ✅ Fait |
| Développement back | PHP POO (MVC), recherche des déchets, connexion admin, CRUD des consignes de tri | ✅ Fait |
| Environnement | Docker (Apache/PHP, MySQL, Adminer) | ✅ Fait |
| Évolutions | Comptes utilisateurs, carte des points de dépôt, défis et badges | 🔜 À venir |

---

## 🎯 Objectifs du projet

- Aider les habitants de Toulouse Métropole à savoir **où et comment trier** leurs déchets
- Favoriser la **réparation plutôt que le remplacement** (dispositif Bonus Réparation, loi AGEC)
- Proposer une **expérience utilisateur différenciante** face aux sites institutionnels (charte graphique chaleureuse, mascotte, gamification)
- Sensibiliser à l'impact environnemental via une **estimation de CO₂ économisé** (indicative, non un chiffre d'émission précis)
- Encourager l'engagement sur la durée grâce à des **défis, badges et un profil personnalisé**
- Respecter les cadres réglementaires : **RGAA** (accessibilité), **RGPD**, **loi AGEC**

---

## ✨ Fonctionnalités clés

**🔍 Navigation et recherche** — Barre de recherche dynamique des consignes de tri (renvoi vers une fiche complète), carte interactive des points de dépôt (données ADEME / Toulouse Métropole, géolocalisation, filtres par type de déchet), et carte des réparateurs labellisés Bonus Réparation (loi AGEC).

**🌱 Engagement éco-responsable** — Défis mensuels avec historique, badges attribués automatiquement selon les défis réalisés, et estimation indicative du CO₂ économisé.

**👤 Compte utilisateur** — Inscription/connexion sécurisées (mots de passe hachés), récupération de mot de passe par e-mail, profil dynamique personnalisé, modification ou suppression du compte.

**🛠️ Administration** — Back-office dédié pour gérer les consignes de tri, les défis et les badges, ainsi que les comptes utilisateurs (consultation et suppression).

**🎨 Expérience utilisateur** — Interface responsive, identité visuelle dédiée (charte graphique, mascotte Leafi), formulaire de contact.

---

## 🎨 Identité visuelle

Charte graphique **« Lime & Miel »** : palette chaude de 9 couleurs, avec un système sémantique par section de navigation. Audit d'accessibilité **RGAA** (contrastes WCAG) et **simulation de daltonisme** réalisés sur la palette.

> Variables CSS centralisées dans `style.css`.

---

## 🛠️ Stack technique

| Domaine | Technologies |
|---|---|
| Front-end | HTML5 sémantique, CSS3 (mobile first), JavaScript vanilla |
| Back-end | PHP 8 orienté objet, architecture MVC, PDO |
| Base de données | MySQL 8 |
| Dépendances | Composer (autoload PSR-4) |
| Environnement | Docker, Docker Compose |
| Versioning | Git / GitHub |

---

## 🚀 Lancer le projet en local

### Option 1 : avec Docker (recommandé)

Prérequis : Docker Desktop.

```bash
git clone https://github.com/francheska-cmyk/SelecTri-site.git
cd SelecTri-site
composer install
docker compose up -d --build
```

| Service | Conteneur | Adresse |
|---|---|---|
| Site (Apache + PHP 8.2) | `selectri-web` | http://localhost:8080 |
| Base MySQL 8 | `selectri-db` | port interne 3306 |
| Adminer (interface de la base) | `selectri-adminer` | http://localhost:8081 |

Au premier lancement, MySQL crée les tables (`App/selectri.sql`) et charge des données de démonstration (`docker/02-donnees-demo.sql`).
Vérifier que les conteneurs tournent : `docker ps`. Arrêter : `docker compose down`.

### Option 2 : sans Docker

Prérequis : PHP 8, MySQL, Composer.

1. `composer install`
2. Importer `App/selectri.sql` dans MySQL, puis créer le compte admin avec `App/admin.sql`.
3. Copier `env.example.php` en `env.php` et y mettre les identifiants de la base.
4. `php -S localhost:8000 -t public public/index.php` puis ouvrir http://localhost:8000

---

## 🌐 Déploiement (hébergement mutualisé Linux)

Stack nécessaire sur le serveur : Apache avec `mod_rewrite`, PHP 8, MySQL, Composer (accès SSH) et un certificat SSL.

1. Récupérer le code depuis GitHub sur le serveur (ou l'envoyer en SFTP).
2. Lancer `composer install --no-dev` pour créer le dossier `vendor`.
3. Faire pointer la racine du site sur le dossier `public/`.
4. Créer la base et un utilisateur MySQL avec seulement les droits `SELECT`, `INSERT`, `UPDATE`, `DELETE`, puis importer `App/selectri.sql`.
5. Créer `env.php` avec les identifiants de production (ce fichier n'est jamais versionné).
6. Créer le compte administrateur avec un mot de passe haché (`App/admin.sql`).
7. Activer le certificat SSL et rediriger le HTTP vers le HTTPS dans `public/.htaccess`.
8. Désactiver l'affichage des erreurs PHP (`display_errors = Off`, `log_errors = On`).

**Vérifications après mise en ligne** : accueil, recherche et fiche s'affichent ; une adresse inconnue renvoie la page 404 ; `http://` redirige vers `https://` ; `/admin/consignes` sans connexion renvoie vers `/connexion` ; ajout, modification et suppression d'une consigne fonctionnent.

---

## 📁 Structure du projet

```
selectri_code/
├── App/
│   ├── Controllers/   (Controller, ControllerWaste, ControllerLogin, ControllerAdmin)
│   ├── Models/        (Model, ModelWasteType, ModelWasteCategory, ModelInstruction, ModelAccount)
│   ├── Views/         (View, ViewHeader, ViewFooter, ViewHome, ViewSearch, ViewFiche, ViewLogin, ViewAdmin, ViewInstructionForm, ViewError404)
│   ├── selectri.sql   (création de la base)
│   └── admin.sql      (création du compte administrateur)
├── Utils/Utils.php    (connexion PDO, nettoyage des saisies)
├── public/
│   ├── index.php      (routeur, point d'entrée unique)
│   ├── .htaccess      (réécriture d'URL)
│   └── assets/        (css, js, images)
├── docker/            (configuration et données de démonstration Docker)
├── Dockerfile
├── docker-compose.yml
├── composer.json
└── env.example.php    (modèle de configuration de la base)
```

---

## 👩‍💻 Auteure

Projet réalisé par **CHARLOT Francheska**, dans le cadre du Titre Professionnel Développeur Web et Web Mobile (Bac+2).

---
