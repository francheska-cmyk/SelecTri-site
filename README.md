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

## ✨ Fonctionnalités

### ✅ Disponibles

**🔍 Recherche des consignes de tri** — Recherche par nom de déchet ou par catégorie, puis fiche du déchet avec sa consigne de tri et, quand la donnée est renseignée, une estimation indicative du CO₂ évité.

**🛠️ Administration** — Connexion sécurisée de l'administrateur (mot de passe haché) et gestion des consignes de tri : ajout, modification, suppression.

**🎨 Expérience utilisateur** — Interface responsive et identité visuelle dédiée (charte graphique, mascotte Leafi).

### 🔜 À venir

**🗺️ Cartes** — Carte interactive des points de dépôt (données ADEME / Toulouse Métropole, géolocalisation, filtres par type de déchet) et carte des réparateurs labellisés Bonus Réparation (loi AGEC).

**🌱 Engagement éco-responsable** — Défis mensuels avec historique, badges attribués selon les défis réalisés et impact collectif.

**👤 Compte utilisateur** — Inscription et connexion, récupération de mot de passe par e-mail, profil personnalisé, modification ou suppression du compte.

**🛠️ Administration étendue** — Gestion des défis, des badges et des comptes utilisateurs.

**✉️ Contact** — Formulaire de contact.

---

## 🎨 Identité visuelle

Charte graphique **« Lime & Miel »** : palette chaude de 9 couleurs, avec un système sémantique par section de navigation. Audit d'accessibilité **RGAA** (contrastes WCAG) et **simulation de daltonisme** réalisés sur la palette.

> Variables CSS centralisées dans `mainStyle.css`.

---

## 🛠️ Stack technique

| Domaine | Technologies |
|---|---|
| Front-end | HTML5 sémantique, CSS3 (mobile first), JavaScript vanilla |
| Back-end | PHP 8 orienté objet, architecture MVC, PDO |
| Base de données | MySQL 8 |
| Dépendances | Composer (autoload PSR-4) |
| Versioning | Git / GitHub |

---

## 🚀 Lancer le projet en local

Prérequis : PHP 8, MySQL et Composer (par exemple avec Laragon).

```bash
git clone https://github.com/francheska-cmyk/SelecTri-site.git
cd SelecTri-site
```

1. Installer les dépendances : `composer install`
2. Importer `App/selectri.sql` dans MySQL, puis créer le compte admin avec `App/admin.sql`.
3. Copier `env.example.php` en `env.php` et y mettre les identifiants de la base.
4. Lancer `php -S localhost:8001 -t public public/index.php` puis ouvrir http://localhost:8001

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
├── composer.json
└── env.example.php    (modèle de configuration de la base)
```

---

## 👩‍💻 Auteure

Projet réalisé par **CHARLOT Francheska**, dans le cadre du Titre Professionnel Développeur Web et Web Mobile (Bac+2).

---
