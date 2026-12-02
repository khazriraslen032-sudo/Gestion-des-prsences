<?php
require 'db.php';
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "e") { header("Location: index.php"); exit; }
$id=$_SESSION["id"];
$y=date('Y');
if(date('m-d')<='12-31' && date('m-d')>='09-15' ){
      $tre="tremestre 1";
      $str="s.dat>='$y-09-15' AND s.dat<='$y-12-31'";
}
else {
      $tre="tremestre 2";
      $str="s.dat>='$y-01-01' AND s.dat<'$y-09-15'";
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
    <section>
        <p><?=  $tre  ?>:</p>
        <table border=1>
        <?php $matire=q("SELECT DISTINCT matiere FROM siences s JOIN etudiant e ON s.id_group=e.id_group WHERE e.id_e='$id' AND $str");
        while($m=mysqli_fetch_row($matire)):
             $el=q("SELECT * FROM siences s JOIN presence p ON s.id_s=p.id_s WHERE s.matiere='$m[0]' AND p.id_e='$id' AND p.pre='a' AND $str");
             $color=(mysqli_num_rows($el)>3)?"red":"green";
             ?>
            <tr>
                <td style="color:<?= $color ?>"><?= $m[0] ?></td>
                <?php
                $pre=q("SELECT p.pre FROM siences s JOIN presence p ON s.id_s=p.id_s WHERE s.matiere='$m[0]' AND p.id_e='$id' AND $str ORDER BY s.dat, s.id_s");
                while($p=mysqli_fetch_row($pre)):
                    $color=($p[0]=="a")?"red":"green";
                ?>
                <td style="color:<?= $color ?>"><?= $p[0] ?></td>
                <?php endwhile; ?>
            </tr>
        <?php endwhile; ?>
        </table>
    </section>
</body>
</html>