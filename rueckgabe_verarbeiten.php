<html>
<body>

	<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">

<div class="container">
<?php
// Zugriff auf Datenbanken
$db = mysqli_connect("localhost", "root", "", "Stadtbuecherei")
      or die("Keine Verbindung");

$AusleiheID = $_POST['AusleiheID'];
$heute = date("Y-m-d");

// 1️⃣ Prüfen, ob diese Ausleihe existiert und noch ausgeliehen ist
$check = mysqli_query($db, "
SELECT * FROM ausleihe
WHERE AusleiheID = '$AusleiheID'
AND Ausleihbar = 'ausgeliehen'
");

$ausleihe = mysqli_fetch_assoc($check);

// MedienID aus der Ausleihe holen
$result = mysqli_query($db, "SELECT MedienID FROM Ausleihe WHERE AusleiheID = '$AusleiheID'");
$row = mysqli_fetch_assoc($result);

$MedienID = $row['MedienID'];

mysqli_query($db, "
UPDATE Medien
SET 
    Bestand = Bestand + 1,
    Ausleihbar = IF(Bestand + 1 > 0, 'Ja', 'Nein')
WHERE MedienID = '$MedienID'
");

if (!$ausleihe) {
    echo "Keine aktive Ausleihe mit dieser ID gefunden!";
    exit();
}

// 2️⃣ Status ändern und Rückgabedatum setzen
mysqli_query($db, "
UPDATE ausleihe
SET Ausleihbar = 'zurueckgegeben',
    Rueckgabedatum = '$heute'
WHERE AusleiheID = '$AusleiheID'
");

echo "Medium erfolgreich zurückgegeben!";

// Datenbank-Verbindung beenden
mysqli_close($db);
?>
<a href="BuecherInfos.php"><button>Buecher</button></a>
</div>
	
</body>
</html>