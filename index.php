<?php 
require 'db.php';
 if ($_SERVER['REQUEST_METHOD']=='POST'){
   session_start();
   $c=$_POST['c'];
   $p=$_POST['p'];
   $req="select * from user  where id='$c' and passeword='$p' ";
   $res=mysqli_query($con,$req);
   if (mysqli_num_rows($res)==1) {
       $t=mysqli_fetch_row($res);
       $_SESSION['id']=$t[0];
       $_SESSION['role']=$t[2];
       if ($t[2]==="e"){
        header('Location:etudiant.php');
        }
        else {
           header('Location:profeseur.php');
           }
        exit;
           }
       else {
        echo "<script>
        alert('information  est invalide')
    </script>";
       }
 
 }



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
    </header>
    <form action="" method="post">
        <section>
            <center>
                <fieldset >
                    <label for="">cin</label>
                    <input type="text" class="id" name="c" id="id"><br>
                    <label for="">mot passe </label>
                    <input type="text" class="p" id="p" name="p"><br>
                    <button type="submit" class="btn">Se connecter</button>
                </fieldset>     
            </center>
        </section>
    </form>
    <footer></footer>
</body>
</html>