<html>
<body>
	<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">
	<link rel="stylesheet" href="testStyles.css">
	<link rel="stylesheet" href="tableStyles.css">
	
<div class="container">
<h1>Leihfristüberschreitung</h1>

<div class="container">
<?php
		// Zugriff auf Datenbanken
            $host = "localhost";
            $benutzer = "root";
            $kenn = "";
			$dbname = "stadtbuecherei";
            $db = mysqli_connect($host, $benutzer, $kenn, $dbname)or exit("keine Verbindung m&ouml;glich");
			
			// 1. Wir holen uns direkt die überfälligen Daten aus der 'ausleihe' Tabelle
			// Wir berechnen die Verspätung direkt im SQL-Befehl
			$sqlbef = "SELECT 
            AusleiheID, 
            KundenID, 
            MedienID, 
            Rueckgabedatum, 
            DATEDIFF(CURRENT_DATE, Rueckgabedatum) AS TageZuSpaet
          FROM ausleihe
          WHERE Ausleihbar = 'ausgeliehen' 
          AND Rueckgabedatum < CURRENT_DATE";

		$sqlerg = mysqli_query($db, $sqlbef);
		$anz = mysqli_num_rows($sqlerg);

		// 2. Ausgabe in der HTML-Tabelle
		echo "<table border='1'>
        <tr>
            <th>AusleiheID</th>
            <th>KundenID</th>
            <th>MedienID</th>
            <th>Fällig am</th>
            <th>Tage zu spät</th>
        </tr>";

while ($row = mysqli_fetch_assoc($sqlerg)) {
    echo "<tr>
            <td>{$row['AusleiheID']}</td>
            <td>{$row['KundenID']}</td>
            <td>{$row['MedienID']}</td>
            <td>{$row['Rueckgabedatum']}</td>
            <td>{$row['TageZuSpaet']}</td>
          </tr>";
}
echo "</table>";
			
			// Datenbank-Verbindung beenden
            mysqli_close ($db)
?>
</div>
<a href="BuecherInfos.php"><button>Zurück</button></a>
</div>
</body>
</html>