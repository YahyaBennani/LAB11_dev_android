<?php
include_once __DIR__ . '/service/PositionService.php';

// Permet de voir les erreurs PHP si elles surviennent
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification des données POST envoyées par Volley
    if (isset($_POST['latitude']) && isset($_POST['longitude'])) {

        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];
        $datePosition = $_POST['date_position'];
        $imei = $_POST['imei'];

        try {
            $service = new PositionService();
            $position = new Position(null, $latitude, $longitude, $datePosition, $imei);
            $service->create($position);
            echo "Succes : Position enregistree";
        } catch (Exception $e) {
            echo "Erreur SQL : " . $e->getMessage();
        }
    } else {
        echo "Erreur : Donnees incompletes (lat/lon manquants)";
    }
} else {
    echo "Info : Le serveur attend une requete POST de l'application mobile";
}
?>
