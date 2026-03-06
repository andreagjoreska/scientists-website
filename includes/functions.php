<?php

// Fonction pour convertir la date au format dd-mm-yyyy en yyyy-mm-dd
function convertDateFormat(string $date) {
    $dateParts = explode('-', $date);  // Séparer la date en jour, mois, année
    if (count($dateParts) != 3) {
        return false;  // Format invalide
    }
    list($day, $month, $year) = $dateParts;
    return $year . '-' . $month . '-' . $day;  // Retourner au format yyyy-mm-dd
}

// Fonction pour valider la date
function validateDate(string $date) : bool{
    // Convertir la date au format yyyy-mm-dd
    $convertedDate = convertDateFormat($date);
    if ($convertedDate === false) {
        return false;  // Format invalide
    }
    return true;  
}

// Vérifier si la date est valide
function estDateValide($date) {
    // Format attendu : YYYY-MM-DD
    $parts = explode('-', $date);
    if (count($parts) !== 3) return false;

    $mois = (int)$parts[1];
    $jour = (int)$parts[0];

    return checkdate($mois, $jour, 2000);  // Vérifier la validité de la date
}

?>

