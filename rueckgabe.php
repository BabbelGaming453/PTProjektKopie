<html>
<body>
	<video autoplay muted loop id="bg-video">
		<source src="Abstract wavy Background.mp4" type="video/mp4">
	</video>
	
	<link rel="stylesheet" href="styles.css">
	<link rel="stylesheet" href="testStyles.css">
<header class='container'>
<h1>Medium zurückgeben</h1>

<div class='container'>
<form action="rueckgabe_verarbeiten.php" method="post">
    AusleiheID:<br>
    <input type="number" name="AusleiheID" required><br><br>

    <input type="submit" value="Zurueckgeben">
</form>
</div>
<a href="BuecherInfos.php"><button>Zurück</button></a>
</header>
</body>
</html>