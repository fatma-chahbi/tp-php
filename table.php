<html>
    <body>
        <?php
        $prenom=isset($_POST['prenom'])?$_POST['prenom']:'';
        $nom=isset($_POST['nom'])?$_POST['nom']:'';
        $email=isset($_POST['email'])?$_POST['email']:'';
        $age=isset($_POST['age'])?$_POST['age']:'';
        echo $_POST['prenom'];
        echo "<br>";
        echo $_POST['nom'];
        echo "<br>";
        echo $_POST['email'];
        echo "<br>";
        echo $_POST['age'];
        echo "<br>";


        echo "<table border='1'>";
        echo "<tr><td>Champ</td><td>Valeur</td></tr>";
        echo"<tr><td>Prénom</td><td>$prenom</td></tr>";
        echo"<tr><td>Nom</td><td>$nom</td></tr>";
       echo" <tr><td>Email</td><td>$email</td></tr>";
       echo"<tr><td>Âge</th><td>$age</td></tr>";
       echo "</table>";
       echo"<img src='téléchargement.jfif'/>";
       
        ?>
              </table>
              <a href="formulaire.html">Retour au formulaire</a>
</body>
</html>