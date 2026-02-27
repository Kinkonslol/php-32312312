<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>
    <?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "zgloszenia";
    $connection = mysqli_connect($server, $username, $password, $database);

    ?>
    <header class="header">
        <h1>Zgoszenia wydarzen</h1>
    </header>
    <div class="lewy">
        <h2>Personel</h2>

        <form method="post">
            <input type="checkbox">
            <label>Policjant</label>
            <input type="checkbox">
            <label>Ratownik</label>
        </form>

        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>Imie</th>
                    <th>Nazwisko</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Jan</td>
                    <td>Kowalski</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Anna</td>
                    <td>Nowak</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Piotr</td>
                    <td>Wisniewski</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Katerzyna</td>
                    <td>Wojcik</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Marcin</td>
                    <td>Kawalczyk</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Adam</td>
                    <td>Wojcik</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Adam</td>
                    <td>Kowalski</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="prawy">
        <h2>Nowe Zgoszenie</h2>
        <ol>
           <?php
$query = "SELECT * FROM personel";
$result = mysqli_query($connection, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<li>" . $row['imie'] . " " . $row['nazwisko'] . "</li>";
    }
} else {
    echo "<li>Brak danych</li>";
}
?>
        </ol>
        <label for="imputd">Wybierz osobę do przypisania</label>
        <input type="text" id="inputd">
        <button>Przypisz</button>
    </div>
    <footer class="footer">
        <p>Stronę wykonał @Kinkonslol</p>
    </footer>
</body>

</html>