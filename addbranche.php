<?php
    require "donnes.php";
     $req = "INSERT INTO branche values ('','$recupernom')";

    if($c->query($req)) echo"inserted";
    else echo "erreur";

?>