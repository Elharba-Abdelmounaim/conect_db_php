*list etudiant*



<?php
    $c= new mysqli("localhost","root","","mohamed");
        if($c->connect_errno){
            die("errour de connexion a la basse de donnes" . $c->connect_errno);
        }
    $sql= "SELECT * FROM etudiants";
    $result = $c->query($sql);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>list des etudiants du branche </h1>
        <table border="2">
            <tr>
                <td>Massar</td>
                <td>nom</td>
                <td>prenom</td>
                <td>supprimer</td>
                <td>modefier</td>
            </tr>
        <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_array()) {
                        echo "<tr>";
                        echo "<td>" . $row[0] . "</td>";
                        echo "<td>" . $row[1] . "</td>";
                        echo "<td>" . $row[2] . "</td>";
                        echo "<td><a href='Supprimer.php?id=" . $row['0'] . "'>Supprimer</a></td>";
                        echo "<td><a href='modifier.php?id=" . $row['1'] . "'>Modifier</a></td>";
                        echo "<td><a href='ajouteretudiant.php?id=" . $row['2'] . "'>ajouter</a></td>";
                        echo "</tr>";
                    }
                }
        ?>
        </table>
        <a href="formul.html">ajouter un branche</a>
    </body>
    </html>