<html>
    <head>
        <title>Daten</title> 
    </head>
    <body>
	<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	<link rel="stylesheet" href="testStyles.css">
	<div class="container">
	<h1>Alle Daten</h1>
	<link rel="stylesheet" href="styles.css">
        <br>
	<div class="container">
	<link rel="stylesheet" href="tableStyles.css">
        <?php
		// Zugriff auf Datenbanken
            $host = "localhost";
            $benutzer = "root";
            $kenn = "";
			$dbname = "stadtbuecherei";
            $db = mysqli_connect($host, $benutzer, $kenn, $dbname)or exit("keine Verbindung m&ouml;glich");
			
			// 1. Die 10 ältesten zurückgegebenen Datensätze löschen
			// Wir sortieren nach AusleiheID, damit die kleinsten Nummern zuerst gelöscht werden
			$sqlDelete = "DELETE FROM ausleihe 
              WHERE Ausleihbar = 'zurueckgegeben' 
              ORDER BY AusleiheID ASC 
              LIMIT 10";

			if (mysqli_query($db, $sqlDelete)) {
			// 2. Den Auto-Increment Zähler korrigieren
			// Das sorgt dafür, dass die ID-Lücken nach dem Löschen wieder 'aufgefüllt' werden können
			$sqlReset = "ALTER TABLE ausleihe AUTO_INCREMENT = 1";
				mysqli_query($db, $sqlReset);
    
				
			} else {
				echo "Fehler beim Löschen: " . mysqli_error($db);
			}
			
		// SQL-Befehle verwenden
            $sqlbef = "SELECT * FROM BIBLIOTHEK;";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
		// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
            echo "<table border=\"1\">
                <tr>
                    <th>BibID</th>
                    <th>Name</th>
                    <th>Telefon</th>
                    <th>Strasse</th>
                    <th>Hausnummer</th>
					<th>PZL</th>
					<th>Ort</th>
                </tr>";
            for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
		    
				echo "<tr>
                        <td>{$row['BibID']}</td>
                        <td>{$row['Name']}</td>
                        <td>{$row['Telefon']}</td>
                        <td>{$row['Strasse']}</td>
                        <td>{$row['Hausnummer']}</td>
						<td>{$row['PZL']}</td>
						<td>{$row['Ort']}</td>
                 </tr>";
			}
			echo "</table>";
			
			// SQL-Befehle verwenden
			$sqlbef = "SELECT * FROM KUNDEN;";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
			// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
			echo "<table border=\"1\">
				<tr>
					<th>KundenID</th>
					<th>Nachname</th>
					<th>Vorname</th>
					<th>Telefon</th>
					<th>EMail</th>
					<th>Strasse</th>
					<th>Hausnummer</th>
					<th>PZL</th>
					<th>Ort</th>
				</tr>";
			for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
				
				echo "<tr>
						<td>{$row['KundenID']}</td>
						<td>{$row['Nachname']}</td>
						<td>{$row['Vorname']}</td>
						<td>{$row['Telefon']}</td>
						<td>{$row['EMail']}</td>
						<td>{$row['Strasse']}</td>
						<td>{$row['Hausnummer']}</td>
						<td>{$row['PZL']}</td>
						<td>{$row['Ort']}</td>
					</tr>";
			}
			echo "</table>";
			
			// SQL-Befehle verwenden
			$sqlbef = "SELECT * FROM medien;";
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
					<th>Bestand</th>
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
						<td>{$row['Bestand']}</td>
					</tr>";
			}
			echo "</table>";
			
			// SQL-Befehle verwenden
			$sqlbef = "SELECT * FROM ausleihe;";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
			// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
			echo "<table border=\"1\">
				<tr>
					<th>AusleiheID</th>
					<th>MedienID</th>
					<th>KundenID</th>
					<th>Ausleihdatum</th>
					<th>Rueckgabedatum</th>
					<th>Ausleihbar</th>
				</tr>";
			for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
				
				echo "<tr>
						<td>{$row['AusleiheID']}</td>
						<td>{$row['MedienID']}</td>
						<td>{$row['KundenID']}</td>
						<td>{$row['Ausleihdatum']}</td>
						<td>{$row['Rueckgabedatum']}</td>
						<td>{$row['Ausleihbar']}</td>
					</tr>";
			}
			echo "</table>";
			
			// SQL-Befehle verwenden
			$sqlbef = "SELECT * FROM admin;";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
			// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
			echo "<table border=\"1\">
				<tr>
					<th>AdminID</th>
					<th>Nachname</th>
					<th>Vorname</th>
					<th>Strasse</th>
					<th>PZL</th>
					<th>Stadt</th>
					<th>Telefonnummer</th>
					<th>EMail</th>
					<th>Status</th>
					<th>Passwort</th>
				</tr>";
			for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
				
				echo "<tr>
						<td>{$row['AdminID']}</td>
						<td>{$row['Nachname']}</td>
						<td>{$row['Vorname']}</td>
						<td>{$row['Strasse']}</td>
						<td>{$row['PZL']}</td>
						<td>{$row['Stadt']}</td>
						<td>{$row['Telefonnummer']}</td>
						<td>{$row['EMail']}</td>
						<td>{$row['Status']}</td>
						<td>{$row['Passwort']}</td>
					</tr>";
			}
			echo "</table>";
			
			// Datenbank-Verbindung beenden
            mysqli_close ($db);
        ?>
		</div>
		
		<!-- Weiterleitung zu anderen Seiten -->
		<a href="index.html"><button>Startseite</button></a>
		<a href="Bücher.php"><button>Bücher</button></a>
		<a href="Hinzufuegen.html"><button>Hinzufuegen</button></a>
		<a href="Loeschen.html"><button>Loeschen</button></a>
		<a href="ausleihe.php"><button>Ausleihe</button></a>
		<a href="rueckgabe.php"><button>Zurueckgabe</button></a>
		<a href="Leihfristueberschreitung.php"><button>Leihfristueberschreitung</button></a>
	</div>
    </body>
</html>