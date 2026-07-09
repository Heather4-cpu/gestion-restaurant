<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Formate un montant en Ariary / devise locale */
function formatMontant($montant): string
{
    return number_format((float)$montant, 0, ',', ' ') . ' Ar';
}

/** Formate une quantité avec son unité */
function formatQuantite($quantite, string $unite): string
{
    $q = (float)$quantite;
    $formatted = (fmod($q, 1) === 0.0) ? number_format($q, 0, ',', ' ') : number_format($q, 2, ',', ' ');
    return $formatted . ' ' . $unite;
}

/** Redirige vers une autre page et arrête l'exécution */
function rediriger(string $chemin): void
{
    header('Location: ' . $chemin);
    exit;
}

/** Enregistre un message flash à afficher sur la prochaine page */
function messageFlash(string $texte, string $type = 'succes'): void
{
    $_SESSION['flash'] = ['texte' => $texte, 'type' => $type];
}

/** Récupère et efface le message flash courant */
function recupererFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Nettoie une chaîne pour affichage sûr en HTML */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/** Détermine le statut d'un produit selon son seuil d'alerte */
function statutStock(float $quantite, float $seuil): string
{
    if ($quantite <= 0) {
        return 'epuise';
    }
    if ($quantite <= $seuil) {
        return 'bas';
    }
    return 'ok';
}
