<html>
<body>

<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">
<div class="container">
<?php

// Zugriff auf Datenbanken
$host = "localhost";
$benutzer = "root";
$kenn = "";

$db = mysqli_connect($host, $benutzer, $kenn, "Stadtbuecherei")
      or die("Keine Verbindung möglich");

// Formularwerte holen
$MedienID = $_POST['MedienID'];
$Autor = $_POST['Autor'];
$Titel = $_POST['Titel'];
$Genre = $_POST['Genre'];
$Standort = $_POST['Standort'];
$AnzahlAusleihen = $_POST['AnzahlAusleihen'];
$Preis = $_POST['Preis'];
$Ausleihbar = $_POST['Ausleihbar'];
$Bestand = $_POST['Bestand'];

//Wenn nicht alle Felder ausgefüllt wurden dann Fehler
if (
    empty($MedienID) ||
    empty($Autor) ||
    empty($Titel) ||
    empty($Genre) ||
    empty($Standort) ||
	empty($AnzahlAusleihen) ||
    empty($Preis) ||
    empty($Ausleihbar) ||
	empty($Bestand)
) {
    echo "Fehler: Bitte alle Felder ausfüllen!";
    exit();
}

// SQL-Anweisung
$sql = "INSERT INTO medien 
(MedienID, Autor, Titel, Genre, Standort, AnzahlAusleihen, Preis, Ausleihbar, Bestand)
VALUES 
('$MedienID', '$Autor', '$Titel', '$Genre', '$Standort', '$AnzahlAusleihen','$Preis', '$Ausleihbar', '$Bestand')";

// Ausführen
if (mysqli_query($db, $sql)) {
    echo "Medien erfolgreich hinzugefügt!";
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