<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Szkolenia i kursy</title>
        <link rel="stylesheet" href="styl.css">
    </head>
    <body>
        <header>
            <h1>SZKOLENIA</h1>
        </header>
        <main>
            <section id="l">
                <table>
                    <tr>
                        <th>Kurs</th>
                        <th>Nazwa</th>
                        <th>Cena</th>
                    </tr>
                    <?php
                        $l=mysqli_connect("127.0.0.1","root","","egzamin");
                        mysqli_set_charset($l,"utf8");
                        $q=mysqli_query($l,"SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC");
                        while($r=mysqli_fetch_row($q))
                        {
                            $img = $r[0].".jpg";
                            echo "<tr>";
                            echo "<td><img src='$img' alt='$r[1]'></td>";
                            echo "<td>$r[1]</td>";
                            echo "<td>$r[2]</td>";
                            echo "</tr>";
                        }
                    ?>
                </table>
            </section>
            <section id="p">
                <h2>Zapisy na kursy</h2>
                <form method="post">
                    <label for="imie">Imie</label><br>
                    <input type="text" name="imie" id="imie"><br>
                    <label for="naz">Nazwisko</label><br>
                    <input type="text" name="naz" id="naz"><br>
                    <label for="wiek">Wiek</label><br>
                    <input type="number" name="wiek" id="wiek"><br>
                    <label for="kurs">Rodzaj kursu</label><br>
                    <select name="kurs" id="kurs">
                        <?php
                            $q = mysqli_query($l,"SELECT nazwa FROM kursy");
                            while($r=mysqli_fetch_row($q))
                            {
                                echo "<option value='$r[0]'>$r[0]</option>";
                            }
                        ?>
                    </select><br>
                    <button type="submit" name="but">Dodaj dane</button>
                </form>
                <?php
                    if(isset($_COOKIE['dane']))
                    {
                        echo $_COOKIE['dane'];
                    }
                    $i=$_POST['imie'] ?? null;
                    $n=$_POST['naz'] ?? null;
                    $w=$_POST['wiek'] ?? null;
                    if(isset($_POST['but']))
                    {
                        if($i and $n and $w)
                        {
                            mysqli_query($l,"INSERT INTO uczestnicy VALUES (NULL,'$i','$n',$w)");
                            echo "<p>Dane uczestnika $i $n zostały dodane</p>";
                        }
                        else
                        {
                            echo "<p>Wprowadź wszystkie dane</p>";
                        }
                    }
                mysqli_close($l);
                ?>
            </section>
        </main>
        <footer>
            <p>Stronę wykonał: 82038408243</p>
        </footer>
    </body>
</html>