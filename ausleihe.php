<html>
	<body>
		<video autoplay muted loop id="bg-video">
			<source src="Abstract wavy Background.mp4" type="video/mp4">
		</video>
<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="suchenStyles.css">
<link rel="stylesheet" href="testStyles.css">
<div class="container">
<h1>Ausleihen</h1>

<div class='container'>
<form action="ausleihe_verarbeiten.php" method="post">

    MedienID:<br>
    <input type="number" name="MedienID" required><br><br>

    KundenID:<br>
    <input type="number" name="KundenID" required><br><br>

    <input type="submit" value="Ausleihen">
</form>
</div>
<a href="BuecherInfos.php"><button>Zurück</button></a>
</div>
</body>
</html>