<?php
/**
 * includes/cookies.php
 * Gestion des cookies : thème, dernière recherche, produits consultés,
 * e-mail mémorisé.
 */

// Noms des cookies utilisés par l'application
const COOKIE_THEME              = 'theme';
const COOKIE_DERNIERE_RECHERCHE = 'derniere_recherche';
const COOKIE_PRODUITS_CONSULTES = 'produits_consultes';
const COOKIE_EMAIL_MEMORISE     = 'email_memorise';

// Durée de vie par défaut : 30 jours (en secondes)
const DUREE_COOKIE_30_JOURS = 30 * 24 * 60 * 60;

/**
 * Crée (ou met à jour) un cookie avec expiration, chemin, httponly et samesite.
 */
function definirCookie(string $nom, string $valeur, int $dureeSecondes = DUREE_COOKIE_30_JOURS): void
{
    setcookie($nom, $valeur, [
        'expires'  => time() + $dureeSecondes, // Date d'expiration
        'path'     => '/',                     // Valable sur tout le site
        'httponly' => true,                    // Inaccessible au JavaScript
        'samesite' => 'Lax',                   // Protection contre le CSRF
    ]);
    // Permet de lire la nouvelle valeur dès la requête en cours
    $_COOKIE[$nom] = $valeur;
}

/**
 * Lit un cookie après avoir vérifié qu'il existe.
 */
function lireCookie(string $nom, ?string $valeurParDefaut = null): ?string
{
    if (isset($_COOKIE[$nom]) && is_string($_COOKIE[$nom])) {
        return $_COOKIE[$nom];
    }
    return $valeurParDefaut;
}

/**
 * Supprime un cookie (expiration dans le passé).
 */
function supprimerCookie(string $nom): void
{
    setcookie($nom, '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[$nom]);
}

/* ------------------------------ Thème ------------------------------ */

/**
 * Retourne le thème choisi : 'clair' (par défaut) ou 'sombre'.
 */
function obtenirTheme(): string
{
    $theme = lireCookie(COOKIE_THEME, 'clair');
    return in_array($theme, ['clair', 'sombre'], true) ? $theme : 'clair';
}

/**
 * Mémorise le thème pendant 30 jours.
 */
function definirTheme(string $theme): void
{
    if (in_array($theme, ['clair', 'sombre'], true)) {
        definirCookie(COOKIE_THEME, $theme, DUREE_COOKIE_30_JOURS);
    }
}

/* ------------------------- Dernière recherche ------------------------- */

/**
 * Mémorise la dernière recherche effectuée.
 */
function memoriserDerniereRecherche(string $motCle): void
{
    $motCle = mb_substr(trim($motCle), 0, 100, 'UTF-8');
    if ($motCle !== '') {
        definirCookie(COOKIE_DERNIERE_RECHERCHE, $motCle, DUREE_COOKIE_30_JOURS);
    }
}

/**
 * Retourne la dernière recherche mémorisée (chaîne vide si aucune).
 */
function obtenirDerniereRecherche(): string
{
    return lireCookie(COOKIE_DERNIERE_RECHERCHE, '') ?? '';
}

/* ----------------------- Produits consultés ----------------------- */

/**
 * Lit la liste des identifiants des produits consultés.
 * La liste est stockée sous forme encodée : base64( JSON ).
 */
function lireProduitsConsultes(): array
{
    $valeurBrute = lireCookie(COOKIE_PRODUITS_CONSULTES);
    if ($valeurBrute === null) {
        return [];
    }

    $json = base64_decode($valeurBrute, true);
    if ($json === false) {
        return [];
    }

    $liste = json_decode($json, true);
    if (!is_array($liste)) {
        return [];
    }

    // Nettoyage : entiers positifs uniquement, 3 éléments au maximum
    $identifiants = array_filter(array_map('intval', $liste), fn($id) => $id > 0);
    return array_slice(array_values($identifiants), 0, 3);
}

/**
 * Ajoute un produit en tête de la liste des 3 derniers produits consultés.
 */
function ajouterProduitConsulte(int $idProduit): void
{
    $liste = lireProduitsConsultes();
    $liste = array_values(array_diff($liste, [$idProduit])); // Évite les doublons
    array_unshift($liste, $idProduit);                      // Le plus récent en premier
    $liste = array_slice($liste, 0, 3);                      // On garde 3 produits

    definirCookie(COOKIE_PRODUITS_CONSULTES, base64_encode(json_encode($liste)), DUREE_COOKIE_30_JOURS);
}
