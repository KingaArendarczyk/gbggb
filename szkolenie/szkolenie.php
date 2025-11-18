<?php 
$polaczenie=mysqli_connect("localhost", "root", "", "szkolenia");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma szkoleniowa</title>
    <link href="szkolenie.css" rel="stylesheet">
</head>
<body>
    <header>
        <img src="baner.jpg" alt="Szkolenia">
    </header>

        <nav>
            <ul>
                <li><a href="index.html">Strona główna</a></li>
                <li><a href="szkolenia.php">Szkolenia</a></li>
            </ul>
        </nav>
        
        <main>
            <?php
                $zapytanie = "SELECT Data, Temat FROM szkolenia ORDER BY Data;";
                $wynik = $polaczenie->query($zapytanie);
                while($wiersz = $wynik->fetch_assoc()) {
                    echo "<p>".$wiersz["Data"]." ".$wiersz['Temat']."</p>";
               
                }
            ?>
        </main>


    <footer>
        <h2> Firma szkoleniowa, ul. Główna 1, 23-456 Warszawa</h2>
        <p> Autor: Kinga Arendarczyk </p>
    </footer> 
</body>
</html>
 <?php
    mysqli_close($polaczenie)
    ?>