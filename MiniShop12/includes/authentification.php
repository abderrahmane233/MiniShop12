<?php
/**
 * includes/authentification.php
 * Gestion de l'utilisateur connecté (stocké dans $_SESSION).
 */

/**
 * Vrai si un utilisateur est connecté.
 */
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']['id']);
}

/**
 * Retourne les informations de l'utilisateur connecté (ou null).
 */
function utilisateurCourant(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

/**
 * Vrai si l'utilisateur connecté a le rôle « admin ».
 */
function estAdministrateur(): bool
{
    return estConnecte() && (($_SESSION['utilisateur']['role'] ?? '') === 'admin');
}

/**
 * Page protégée : redirige vers la connexion si l'utilisateur n'est pas connecté.
 */
function exigerConnexion(): void
{
    if (!estConnecte()) {
        definirMessage('erreur', 'Veuillez vous connecter pour accéder à cette page.');
        redirigerVers(url('connexion.php') . '?redirection=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
    }
}

/**
 * Page réservée aux administrateurs.
 */
function exigerAdministrateur(): void
{
    exigerConnexion();
    if (!estAdministrateur()) {
        definirMessage('erreur', 'Accès réservé aux administrateurs.');
        rediriger('index.php');
    }
}

/**
 * Connecte l'utilisateur : régénère l'identifiant de session (anti fixation)
 * puis conserve ses informations (sans le mot de passe) dans $_SESSION.
 */
function connecterUtilisateur(array $utilisateur): void
{
    session_regenerate_id(true);

    $_SESSION['utilisateur'] = [
        'id'    => (int) $utilisateur['id'],
        'nom'   => $utilisateur['nom'],
        'email' => $utilisateur['email'],
        'role'  => $utilisateur['role'],
    ];
}

/**
 * Déconnexion : destruction COMPLÈTE de la session.
 */
function deconnecterUtilisateur(): void
{
    // 1) Vider toutes les variables de session
    $_SESSION = [];

    // 2) Supprimer le cookie de session côté navigateur
    if (ini_get('session.use_cookies')) {
        $parametres = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $parametres['path'],
            'domain'   => $parametres['domain'],
            'secure'   => $parametres['secure'],
            'httponly' => $parametres['httponly'],
            'samesite' => 'Lax',
        ]);
    }

    // 3) Détruire la session côté serveur
    session_destroy();
}
