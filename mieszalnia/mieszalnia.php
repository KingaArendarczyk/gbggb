<?php
$polaczenie=mysqli_connect('localhost', 'root', '', 'mieszalnia');
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mieszalnia farb</title>
    <link rel="icon" type="baner.png" href="fav.png" sizes="32x32">
    <link href="mieszalnia.css" rel="stylesheet">
</head>
<body>
    <header>
          <img src="baner.png" alt="Mieszalnia farb">
    </header>
     <nav>
            <a href="kw1.png">KWERENDA1</a>
            <a href="kw2.png">KWERENDA2</a>
            <a href="kw3.png">KWERENDA3</a>
            <a href="kw4.png">KWERENDA4</a>
    </nav>

    <main>
         <table>
                <tr>
                    <th>Nr zamówienia</th>
                    <th>Nazwisko</th>
                    <th>Imię</th>
                    <th>Kolor</th>
                    <th>Pojemność [ml]</th>
                    <th>Data odbioru</th>
                </tr>
                  <?php
                    if(isset($_POST['wyszukaj'])) {
                        $dataod = $_POST['dataod'];
                        $datado = $_POST['datado'];
                        $zapytanie = "SELECT nazwisko, imie, zamowienia.id, kod_koloru, pojemnosc, data_odbioru FROM klienci JOIN zamowienia ON klienci.id = id_klienta WHERE data_odbioru >= '$dataod' AND data_odbioru <= '$datado' ORDER BY data_odbioru;";
                        $wynik = $polaczenie->query($zapytanie);
                        while ($wiersz = $wynik->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $wiersz["id"] . "</td>";
                            echo "<td>" . $wiersz["nazwisko"] . "</td>";
                            echo "<td>" . $wiersz["imie"] . "</td>";
                            echo "<td style='background-color: #".$wiersz["kod_koloru"].";'>" . $wiersz["kod_koloru"] . "</td>";
                            echo "<td>" . $wiersz["pojemnosc"] . "</td>";
                            echo "<td>" . $wiersz["data_odbioru"] . "</td>";
                            echo "</tr>";
                        }
                    }
                    else {
                        $zapytanie = "SELECT nazwisko, imie, zamowienia.id, kod_koloru, pojemnosc, data_odbioru FROM klienci JOIN zamowienia ON klienci.id = id_klienta ORDER BY data_odbioru;";
                        $wynik = $polaczenie->query($zapytanie);
                        while ($wiersz = $wynik->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $wiersz["id"] . "</td>";
                            echo "<td>" . $wiersz["nazwisko"] . "</td>";
                            echo "<td>" . $wiersz["imie"] . "</td>";
                            echo "<td style='background-color: #".$wiersz["kod_koloru"].";'>" . $wiersz["kod_koloru"] . "</td>";
                            echo "<td>" . $wiersz["pojemnosc"] . "</td>";
                            echo "<td>" . $wiersz["data_odbioru"] . "</td>";
                            echo "</tr>";
                        }
                    }
          
          ?>
          </table>
    </main>
    <footer>
        <h3>Egzamin INF.03</h3>
        <p>Autor: Kinga Arendarczyk</p>
    </footer>

  
</body>
</html>