<!DOCTYPE html>
<html>
<video autoplay muted loop id="bg-video">
  <source src="Abstract wavy Background.mp4" type="video/mp4">
</video>

<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="testStyles.css">

<div class="container">
    <h1>Ausleihbare Medien</h1>
<div class="container">
<link rel="stylesheet" href="tableStyles.css">
<?php
// Zugriff auf Datenbanken
            $host = "localhost";
            $benutzer = "root";
            $kenn = "";
			$dbname = "stadtbuecherei";
            $db = mysqli_connect($host, $benutzer, $kenn, $dbname)or exit("keine Verbindung m&ouml;glich");
			
			// SQL-Befehle verwenden
			$sqlbef = "SELECT * FROM medien WHERE Ausleihbar = 'Ja';";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
			// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
			echo "<table border=\"1\">
				<tr>
					<th>MedienID</th>
					<th>Autor</th>
					<th>Titel</th>
					<th>Genre</th>
					<th>Standort</th>
					<th>AnzahlAusleihen</th>
					<th>Preis</th>
					<th>Ausleihbar</th>
				</tr>";
			for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
				
				echo "<tr>
						<td>{$row['MedienID']}</td>
						<td>{$row['Autor']}</td>
						<td>{$row['Titel']}</td>
						<td>{$row['Genre']}</td>
						<td>{$row['Standort']}</td>
						<td>{$row['AnzahlAusleihen']}</td>
						<td>{$row['Preis']}</td>
						<td>{$row['Ausleihbar']}</td>
					</tr>";
			}
			echo "</table>";
			
			// Datenbank-Verbindung beenden
            mysqli_close ($db);
?>
</div>

<a href="adminLogin.html"><button>Admin Login</button></a>
<a href="index.html"><Button>Startseite</Button></a>
<a href="SuchenVerfasser.html"><Button>Suche</Button></a>

</div>

</html>