<?php 
$polaczenie=mysqli_connect("localhost", "root", "", "szachy")
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOŁO SZACHOWE</title>
    <link href="szachy.css" rel="stylesheet">
</head>
<body>
    <header>
        <h2>Koło szachowe <em> gambit piona </em></h2>
    </header>
    <main>
        <aside>
            <section class="lewo">
                <h4> Polecane linki </h4>
                    <nav>
                        <a href="kw1.png">KWERENDA1</a>
                        <a href="kw2.png">KWERENDA2</a>
                        <a href="kw3.png">KWERENDA3</a>
                        <a href="kw4.png">KWERENDA4</a>
                    </nav>
        </aside>
        <div>
        <section class="prawo">
            <h3> Najlepsi gracze naszego koła </h3>
            <table>
                <tr>
                    <th>Pozycja</th>
                    <th>Pseudonim</th>
                    <th>Tytuł</th>
                    <th>Ranking</th>
                    <th>Klasa</th>
                </tr>

                <form>
                    <button type="Submit">Losuj nową parę graczy </button>
                </form>
            
            </table>
        </div>
    </main>
    

            <footer>
                <p> Stronę wykonała: Kinga Arendarczyk </P>
            </footer>
</body>
</html>