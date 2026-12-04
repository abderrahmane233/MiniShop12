<?php
/**
 * includes/outils.php
 * Fonctions utilitaires : sécurité XSS, URL, messages, CSRF
 * et traitement des chaînes de caractères.
 */

/* ------------------------------------------------------------------
 * SÉCURITÉ ET NAVIGATION
 * ------------------------------------------------------------------ */

/**
 * Protection contre les failles XSS : à utiliser sur TOUTE donnée affichée.
 */
function echapper(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Construit l'URL complète d'une page du projet (ex. url('panier.php')).
 */
function url(string $page = ''): string
{
    return URL_BASE . '/' . ltrim($page, '/');
}

/**
 * Redirection vers un chemin complet puis arrêt du script.
 */
function redirigerVers(string $cheminComplet): void
{
    header('Location: ' . $cheminComplet);
    exit;
}

/**
 * Redirection vers une page du projet.
 */
function rediriger(string $page): void
{
    redirigerVers(url($page));
}

/**
 * Valide un chemin de retour (évite les redirections vers un site externe).
 * Retourne le chemin s'il est sûr, sinon l'URL de la page par défaut.
 */
function cheminRetourSur(?string $chemin, string $pageParDefaut = 'index.php'): string
{
    if (
        is_string($chemin)
        && $chemin !== ''
        && $chemin[0] === '/'
        && strpos($chemin, '//') !== 0
        && strpos($chemin, '\\') === false
        && strpos($chemin, "\r") === false
        && strpos($chemin, "\n") === false
    ) {
        return $chemin;
    }
    return url($pageParDefaut);
}

/* ------------------------------------------------------------------
 * MESSAGES FLASH (affichés une seule fois, stockés en session)
 * ------------------------------------------------------------------ */

/**
 * Enregistre un message ('succes' ou 'erreur') pour la prochaine page.
 */
function definirMessage(string $type, string $texte): void
{
    $_SESSION['messages'][] = ['type' => $type, 'texte' => $texte];
}

/**
 * Récupère puis efface les messages en attente.
 */
function recupererMessages(): array
{
    $messages = $_SESSION['messages'] ?? [];
    unset($_SESSION['messages']);
    return $messages;
}

/* ------------------------------------------------------------------
 * PROTECTION CSRF (formulaires POST)
 * ------------------------------------------------------------------ */

/**
 * Retourne le jeton CSRF de la session (créé s'il n'existe pas).
 */
function jetonCsrf(): string
{
    if (empty($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

/**
 * Génère le champ caché HTML contenant le jeton CSRF.
 */
function champCsrf(): string
{
    return '<input type="hidden" name="jeton_csrf" value="' . echapper(jetonCsrf()) . '">';
}

/**
 * Vérifie que le jeton CSRF envoyé en POST est valide.
 */
function verifierCsrf(): bool
{
    $jetonRecu = $_POST['jeton_csrf'] ?? '';
    return is_string($jetonRecu)
        && isset($_SESSION['jeton_csrf'])
        && hash_equals($_SESSION['jeton_csrf'], $jetonRecu);
}

/* ------------------------------------------------------------------
 * TRAITEMENT DES CHAÎNES DE CARACTÈRES
 * ------------------------------------------------------------------ */

/**
 * Génère un slug à partir d'un texte.
 * Exemple : « Clé USB 64 Go » devient « cle-usb-64-go ».
 */
function creerSlug(string $texte): string
{
    // 1) Minuscules (compatible avec les caractères accentués)
    $texte = mb_strtolower(trim($texte), 'UTF-8');

    // 2) Suppression des accents
    $accents = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a',
        'ç' => 'c',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ñ' => 'n',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ý' => 'y', 'ÿ' => 'y',
        'œ' => 'oe', 'æ' => 'ae',
    ];
    $texte = strtr($texte, $accents);

    // 3) Tout ce qui n'est pas une lettre ou un chiffre devient un tiret
    $texte = preg_replace('/[^a-z0-9]+/', '-', $texte);

    // 4) Suppression des tirets au début et à la fin
    $texte = trim((string) $texte, '-');

    return $texte !== '' ? $texte : 'produit';
}

/**
 * Retourne une description raccourcie (100 caractères maximum suivis de « ... »).
 */
function descriptionCourte(string $texte, int $longueurMax = 100): string
{
    $texte = trim($texte);

    if (mb_strlen($texte, 'UTF-8') <= $longueurMax) {
        return $texte;
    }
    return rtrim(mb_substr($texte, 0, $longueurMax, 'UTF-8')) . ' ...';
}

/**
 * Formate un prix : 1250 devient « 1 250,00 MAD ».
 */
function formaterPrix(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' MAD';
}
