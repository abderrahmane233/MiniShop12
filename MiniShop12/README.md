# MiniShop – Mini-projet PHP 8 (Licence IDAI)

Application web de boutique en ligne : catalogue de produits, panier, commandes,
espace d'administration. Développée en **PHP 8** avec **MySQL / PDO**, sans framework PHP.

## 1. Installation

1. Installer **XAMPP** (ou WAMP) avec PHP 8.x et MySQL/MariaDB, puis démarrer **Apache** et **MySQL**.
2. Copier le dossier du projet `MiniShop` dans `C:\xampp\htdocs\`.
3. Ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin`), onglet **Importer**,
   puis choisir le fichier `minishop.sql` (il crée la base `minishop`, les tables et les données de test).
4. Vérifier les paramètres de connexion dans `config/db.php`
   (par défaut : hôte `localhost`, utilisateur `root`, mot de passe vide).
5. Ouvrir le site : **http://localhost/MiniShop/**

## 2. Comptes de test

| Rôle           | E-mail               | Mot de passe |
|----------------|----------------------|--------------|
| Administrateur | `admin@minishop.ma`  | `Admin123!`  |
| Client         | `client@minishop.ma` | `Client123!` |

## 3. Structure du projet

```
MiniShop/
├── config/db.php                    Connexion PDO centralisée
├── includes/
│   ├── init.php                     Chargement des fichiers + session_start()
│   ├── outils.php                   XSS, CSRF, messages, slug, prix, description courte
│   ├── cookies.php                  Thème, dernière recherche, produits consultés, e-mail
│   ├── authentification.php         Gestion de la session / des rôles
│   ├── fonctions_utilisateurs.php   Accès PDO : utilisateurs
│   ├── fonctions_produits.php       Accès PDO : produits (CRUD + recherche)
│   ├── fonctions_panier.php         Panier en session (tableaux)
│   ├── fonctions_commandes.php      Commandes (transaction PDO)
│   ├── entete.php / pied.php        Gabarit commun des pages
├── admin/
│   ├── produits.php                 Liste des produits (admin)
│   ├── produit_formulaire.php       Ajout et modification (admin)
│   └── produit_supprimer.php        Suppression (admin)
├── assets/css/style.css             Styles (thèmes clair / sombre)
├── index.php                        Catalogue + recherche
├── produit.php                      Détail d'un produit
├── inscription.php / connexion.php / deconnexion.php
├── panier.php / commander.php / commandes.php
├── preferences.php                  Choix du thème (cookie)
├── minishop.sql                     Structure + données de test
└── README.md
```

## 4. Fonctionnalités réalisées

**Authentification (sessions)** : inscription, connexion, déconnexion, pages protégées
(redirection vers la connexion), utilisateur conservé dans `$_SESSION`,
régénération de l'identifiant de session à la connexion, destruction complète à la déconnexion.

**Catalogue (PDO + chaînes)** : liste des produits depuis la base, recherche par mot-clé
insensible à la casse, description raccourcie (100 caractères + « ... »), génération
automatique du slug (« Clé USB 64 Go » → `cle-usb-64-go`), prix formatés (`1 250,00 MAD`).

**Gestion des produits (CRUD, rôle admin)** : ajouter, modifier, supprimer.

**Panier (sessions + tableaux)** : ajouter, modifier la quantité, retirer, vider ;
stocké dans `$_SESSION['panier']` (`id_produit => quantité`) ; total calculé avec
`array_column` et `array_sum` ; validation de la commande avec une **transaction PDO**
(`commandes` + `lignes_commande`) puis vidage du panier.

**Cookies** : thème clair/sombre (30 jours), dernière recherche, 3 derniers produits
consultés (liste encodée en JSON + base64), option « Se souvenir de mon e-mail ».
Tous les cookies utilisent `setcookie()` avec expiration, chemin, `httponly` et `samesite`.

## 5. Sécurité

- Mots de passe hachés (`password_hash` / `password_verify`).
- Requêtes préparées PDO partout (injections SQL).
- Échappement systématique des affichages avec `echapper()` (XSS).
- Jeton CSRF sur tous les formulaires POST.
- Redirections de retour validées (pas de redirection vers un site externe).
