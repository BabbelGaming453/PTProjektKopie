<?php
// Zugriff auf Datenbanken
            $host = "localhost";
            $benutzer = "root";
            $kenn = "";
			$dbname = "Stadtbuecherei";
            $db = mysqli_connect($host, $benutzer, $kenn, $dbname)or exit("keine Verbindung m&ouml;glich");
			
			// SQL-Befehle verwenden
            $sqlbef = "SELECT Vorname, Passwort FROM admin WHERE Vorname='".$_POST['Vorname']."' AND Passwort='".$_POST['Passwort']."';";
            $sqlerg = mysqli_query ($db, $sqlbef);
			
			$anz = mysqli_num_rows($sqlerg);
			
			// Datenbank-Verbindung beenden
			mysqli_close($db);
			
			if($anz == 1)
			{
				include "BuecherInfos.php";
			}
			else
			{
				echo "Wrong Password or User!";
			}
?>