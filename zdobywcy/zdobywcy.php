<?php
$polaczenie=mysqli_connect('localhost', 'root', '', 'zdobywcy');
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZDOBYWCY GÓR</title>
    <link href="zdobywcy.css" rel="stylesheet">
</head>
<body>
    <header>
        <h1> Klub zdobywców gór polskich </h1>
    </header>
    <nav>
            <a href="kw1.png">KWERENDA1</a>
            <a href="kw2.png">KWERENDA2</a>
            <a href="kw3.png">KWERENDA3</a>
            <a href="kw4.png">KWERENDA4</a>
    </nav>
    <main>
         <aside>
            <section class="lewo">
            <img src="logo.png" alt="logo zdobywcy">
            <h3> razem z nami: </h3>
            <table>
                <ul>
                    <li>wyjazdy</li>
                    <li>szkolenia</li>
                    <li>rekreacja</li>
                    <li>wypoczynek</li>
                    <li>wyzwania</li>
                </ul>
            </table>
        </aside> 
    </main>

         <div>
        <section class="prawo">
            <h2>Dołącz do naszego zespołu!</h2>
            <p>Wpisz swoje dane do fomularza</p>

            <form method="POST" action="">
        Nazwisko: <input type="text" name="nazwisko"><br>
        Imie: <input type="text" name="imie"><br>
        Funkcja: <input type="text" name="funkcja"><br>
        Email: <input type="email" name="mail"><br>
        <input type="sumbit" name="zapisz" value="zapisz do bazy">

            </form>
                <?php
                    if (isset ($_POST['zapisz'])) {
                    $nazwisko=$_POST['nazwisko'];
                    $imie=$_POST['imie'];
                    $funkcja=$_POST['funkcja'];
                    $email-$_POST['mail'];
                    }

                   if(isset($_POST["funkcja"])) {
                        $funkcja = $_POST['funkcja'];
                        $zapytanie = "SELECT uczestnik, przewodnik, zaopatrzeniowiec, ratownik FROM osoby WHERE Funkcja = '$funkcja';";
                        $wynik = $polaczenie->query($zapytanie);
                        while($wiersz = $wynik->fetch_assoc()) {
                            echo "<tr>";
                                echo "<td>" . $wiersz["uczestnik"] . "</td>";
                                echo "<td>" . $wiersz["przewodnik"] . "</td>";
                                echo "<td>" . $wiersz["zaopatrzeniowiec"] . "</td>";
                                echo "<td>" . $wiersz["ratownik"] . "</td>";
                            echo "</tr>";
                        }
                    }
                ?>

        </div>


    

    <footer>
        <p>Stronę wykonała: Kinga Arendarczyk 4ti </p>
</body>
</html>