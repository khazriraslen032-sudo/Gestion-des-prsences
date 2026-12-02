<?php
require 'db.php';
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "e") { header("Location: index.php"); exit; }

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
        <a href="logout.php">déconnecté</a>
    </header>
    <section>
        <div>
            <form action="" method="post">
             <input type="hidden" name="page" value="enregistrement">   
            <input type="submit" value="enregistrement">
        </form>
        <form action="" method="post">
             <input type="hidden" name="page" value="history">   
            <input type="submit" value="history">
        </form>           
        </div>
        <fieldset>
        
         <iframe src="<?= $_POST["page"] ?? "enregistrement" ?>.php" allow="camera" frameborder="0">

         </iframe>

        </fieldset>
    </section>
    <footer></footer>
</body>
</html>