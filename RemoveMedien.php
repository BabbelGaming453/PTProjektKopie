<html>
<body>
<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">
<div class='container'>
<?php
// Zugriff auf Datenbanken
$host = "localhost";
$benutzer = "root";
$kenn = "";

$db = mysqli_connect($host, $benutzer, $kenn, "Stadtbuecherei")
      or die("Keine Verbindung möglich");

$MedienID = $_POST['MedienID'];

// Prüfen ob leer
if ($MedienID === "") {
    echo "Bitte MedienID eingeben!";
    exit();
}

// SQL-Befehl
$sql = "DELETE FROM medien WHERE MedienID = '$MedienID'";

// Ausführen
if (mysqli_query($db, $sql)) {
    if (mysqli_affected_rows($db) > 0) {
        echo "Medium erfolgreich gelöscht!";
    } else {
        echo "Keine Medien mit dieser ID gefunden!";
    }
} else {
    echo "Fehler: " . mysqli_error($db);
}

// Datenbank-Verbindung beenden
mysqli_close($db);
?>
<a href="BuecherInfos.php"><button>Buecher</button></a>
</div>
</body>
</html>