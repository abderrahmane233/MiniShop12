<?php
/**
 * preferences.php - Enregistre le thème choisi (clair / sombre) dans un cookie
 * valable 30 jours, puis revient à la page précédente.
 */
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierCsrf()) {
    $theme = (string) ($_POST['theme'] ?? '');
    definirTheme($theme);
}

redirigerVers(cheminRetourSur((string) ($_POST['retour'] ?? ''), 'index.php'));
