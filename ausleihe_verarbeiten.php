<html>
<body>

<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">

<div class='container'>
<?php
// Zugriff auf Datenbanken
$db = mysqli_connect("localhost", "root", "", "Stadtbuecherei")
      or die("Keine Verbindung");

$MedienID = $_POST['MedienID'];
$KundenID = $_POST['KundenID'];

$heute = date("Y-m-d");
$rueckgabe = date("Y-m-d", strtotime("+14 days"));

// Prüfen ob Medium existiert
$medienCheck = mysqli_query($db, "SELECT Ausleihbar, Bestand FROM Medien WHERE MedienID = '$MedienID'");
$medium = mysqli_fetch_assoc($medienCheck);

if ($medium['Ausleihbar'] == 'Nein' || $medium['Bestand'] <= 0) {
    echo "Dieses Buch kann aktuell nicht ausgeliehen werden!";
    exit();
}

// Prüfen ob Kunde existiert
$kundenCheck = mysqli_query($db, "SELECT * FROM Kunden WHERE KundenID = '$KundenID'");
$kunde = mysqli_fetch_assoc($kundenCheck);

if (!$kunde) {
    echo "Kunde existiert nicht!";
    exit();
}

$check = mysqli_query($db, "SELECT * FROM medien WHERE Ausleihbar = 'Ja'");
$ausleihe = mysqli_fetch_assoc($check);

if (!$ausleihe) {
    echo "Kein Bestand verfuegbar!";
    exit();
}

// Eintrag in ausleihe
mysqli_query($db, "
INSERT INTO ausleihe (MedienID, KundenID, Ausleihdatum, Rueckgabedatum, Ausleihbar)
VALUES ('$MedienID', '$KundenID', '$heute', '$rueckgabe', 'ausgeliehen')
");

// Bestand reduzieren
mysqli_query($db, "UPDATE Medien SET Bestand = Bestand - 1,
Ausleihbar = IF(Bestand - 1 <= 0, 'Nein', 'Ja')
WHERE MedienID = '$MedienID'
AND Bestand > 0");

echo "Medium erfolgreich ausgeliehen! Rückgabe bis: $rueckgabe";

// Datenbank-Verbindung beenden
mysqli_close($db);
?>
	<a href="BuecherInfos.php"><button>Buecher</button></a>
</div>
</body>
</html>