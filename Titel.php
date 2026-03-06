<head>
<!-- Titelname -->
        <title>Titel</title>
    </head>
    <body>
	<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="tableStyles.css">
	<link rel="stylesheet" href="testStyles.css">
	
	<div class="container">
	<h1>Suche</h1>
	
	<link rel="stylesheet" href="styles.css">
        <br>
	<div class="container">
        <?php
		// Zugriff auf Datenbanken
            $host = "localhost";
            $benutzer = "root";
            $kenn = "";
            $db = mysqli_connect($host, $benutzer, $kenn, "Stadtbuecherei")or exit("keine Verbindung m&ouml;glich");
			
		// SQL-Befehle verwenden
            $search = isset($_POST['search']) ? $_POST['search'] : '';

			$sqlbef = "SELECT Titel, Autor, Standort, Ausleihbar FROM medien WHERE Titel='$search' OR Autor='$search' OR Standort='$search';";
			$sqlerg = mysqli_query($db, $sqlbef);
			
		// Ausgabe der Ergebnisse in einer Schleife
            $anz = mysqli_num_rows($sqlerg);
            echo"<table border=\"1\">
                <tr>
                    <th>Autor</th>
                    <th>Titel</th>
					<th>Standort</th>
					<th>Ausleihbar</th>
                </tr>";
            for($i=0;$i<$anz;$i++)
			{
				$row = mysqli_fetch_array($sqlerg, MYSQLI_ASSOC);
		    
				echo "<tr>
                        <td>{$row["Autor"]}</td>
                        <td>{$row["Titel"]}</td>
						<td>{$row["Standort"]}</td>
						<td>{$row["Ausleihbar"]}</td>
                 </tr>";
			}
			echo "</table>";
			
		// Datenbank-Verbindung beenden
            mysqli_close ($db);
        ?>
		</div>
		<!-- Link zur Weiterleitung zu der Seite BuecherInfos.php -->
        <a href="bücher.php"><Button>Bücher</Button></a>
		</div>
    </body>
</html>