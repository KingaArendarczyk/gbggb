<?php
$polaczenie=mysqli_connect("localhost", "root", "", "baza")
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piekarnia</title>
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <img src="wypieki.png" alt="Produkty naszej piekarni">
    
    <nav>
            <a href="kw1.png">KWERENDA1</a>
            <a href="kw2.png">KWERENDA2</a>
            <a href="kw3.png">KWERENDA3</a>
            <a href="kw4.png">KWERENDA4</a>
    </nav>
    <header>

    <h1> WITAMY </h1>
    <h4> NA STRONIE PIEKARNI </h4>
    <p>Od 31 lat oferujemy najwyższej jakości pieczywo. Naturalnie świeże, naturalnie smaczne. Pieczemy wyłącznie wypieki na naturalnym zakwasie bez polepszaczy i zagęstników. Korzystamy wyłącznie z najlepszych ziaren pochodzących z ekologicznych upraw położonych w rejonach zgierskim i ozorkowskim. </p>
    </header>
     
    <main>
        <h4> Wybierz rodzaj wypiekow </h4>
        <form action="piekarnia.php" method="post">
            <select name="rodzaj" id="rodzaj">
       <?php
                $zapytanie = "SELECT DISTINCT Rodzaj FROM wyroby ORDER BY Rodzaj DESC;";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                   while($wiersz= $wynik->fetch_assoc()) {
                            echo 
                            "<option value='" . $wiersz["Rodzaj"] . "'>" . $wiersz["Rodzaj"] . "</option>";
                        }
                        ?>

            </select>
            <button type="Submit"> wybierz</button>
        </form>
         <table>
                <tr>
                    <th>Rodzaj</th>
                    <th>Nazwa</th>
                    <th>Gramatura</th>
                    <th>Cena</th>
                </tr>

                 <?php
                    if(isset($_POST["rodzaj"])) {
                        $rodzaj = $_POST['rodzaj'];
                        $zapytanie = "SELECT Rodzaj, Nazwa, Gramatura, Cena FROM wyroby WHERE Rodzaj = '$rodzaj';";
                        $wynik = $polaczenie->query($zapytanie);
                        while($wiersz = $wynik->fetch_assoc()) {
                            echo "<tr>";
                                echo "<td>" . $wiersz["Rodzaj"] . "</td>";
                                echo "<td>" . $wiersz["Nazwa"] . "</td>";
                                echo "<td>" . $wiersz["Gramatura"] . "</td>";
                                echo "<td>" . $wiersz["Cena"] . "</td>";
                            echo "</tr>";
                        }
                    }
                ?>
        </table>
    </main>
    <footer>
        <p> Autor: Kinga Arendarczyk </p>
    </footer>
</body>
</html>