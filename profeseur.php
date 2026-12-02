<?php
require 'db.php';
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "p") { header("Location: index.php"); exit; }
$sid = (int)($_GET['s'] ?? 0);
$s = $sid != 0;                      
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST["action"] == "start") {
        $g = (int)$_POST[       "g"];
        $c = $_SESSION['id'];
        $m = $_POST["m"];
        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        q("INSERT INTO siences(id_group,id_profseur,matiere,code,dat) VALUES($g,'$c','$m','$code',CURDATE())");
        $sid = mysqli_insert_id($con);
        $etu = q("SELECT id_e FROM etudiant WHERE id_group=$g");
        while ($e=mysqli_fetch_row($etu )){
            q("INSERT INTO presence VALUES($sid,'$e[0]','a')");
        }
    } else {
        $e = $_POST["e"];
        $a = $_POST["action"];      
        q("UPDATE presence SET pre='$a' WHERE id_e='$e' AND id_s=$sid");
    }
    header("Location: profeseur.php?s=$sid");
    exit;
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
        <a href="logout.php">déconnecté</a>
    </header>
    <?php if (!$s):
    $id=$_SESSION['id'];
    $groupes=q("SELECT DISTINCT p.id_g, g.nom FROM groupe g JOIN pref_groupe_mat p ON g.id_group=p.id_g WHERE id_profseur='$id' ORDER BY g.nom;");
    $mat=q("SELECT  distinct(nomMat ) from pref_groupe_mat  where id_profseur='$id' order by nomMAT;");?>
    <section>
    <form action="" method="post">
        <fieldset>
            <input type="hidden" name="action" value="start">
            <label for="">groupe</label>
            <select name="g" id="" >
                <?php while($g=mysqli_fetch_row($groupes)): ?>
                <option value="<?=  $g[0] ?>"><?=   $g[1]  ?></option>
                <?php endwhile; ?>
            </select>
            <label for="">matiere</label>
            <select name="m" id="m" class="m" >
                <?php while($m=mysqli_fetch_row($mat)): ?>
                <option value="<?=   $m[0] ?>"><?=  $m[0]  ?></option>
                <?php endwhile; ?>
            </select>
            <input type="submit" value="cree sience" id="cree" name="cree"> 
        </fieldset>
    </form>
  
    </section>
    <?php else: 
        $precense=q("SELECT e.id_e , e.nom , pre FROM etudiant e JOIN presence p ON e.id_e = p.id_e WHERE p.id_s=$sid ORDER BY e.nom;");
        ?>
    <section class="box">
      <div id="qr" style="display:flex;justify-content:center;margin:1rem 0"></div>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
      <script>
      const qr = new QRCode(document.getElementById('qr'), {width: 280, height: 280});
      let dernier = '';
      async function majQr() {
        try {
          const r = await (await fetch('qr.php?s=<?= (int)$sid ?>')).json();
          if (r.t && r.t !== dernier) { dernier = r.t; qr.makeCode(r.t); }
        } catch (e) {}
      }
      majQr();
      setInterval(majQr, 3000);
      </script>
    </section>
<section id="liste">
<table>
   <tr>
    <td><label for="">id etudiant</label></td>
    <td>nom etudiant</td>
    <td>precense</td>
   </tr>
   <?php while($p=mysqli_fetch_row($precense)): ?>
    <tr>
        <td><?= $p[0] ?></td>
        <td><?= $p[1] ?></td>
        <td>
            <form action="" method="post">
            <input type="hidden" name="action" value="<?= $p['2']=='p' ? 'a' : 'p' ?>">
            <input type="hidden" name="e" value="<?= $p[0] ?>">
            <input type="submit" class="<?= $p['2'] ?>" value="<?= $p['2']=='p' ? 'Présent' :'Absent' ?>" >
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
    
</table>
</section>    
<?php if ($s ): ?>
    <script>
        
        setInterval(async () => {
            try {
    const t = await (await fetch(location.href)).text();
    const n = new DOMParser().parseFromString(t, 'text/html').getElementById('liste');
    const c = document.getElementById('liste');
    if (n && n.innerHTML !== c.innerHTML) c.innerHTML = n.innerHTML;
  } catch (e) {}
}, 5000);
</script>
<?php endif; ?>
<?php endif; ?>
    <footer></footer>
</body>
</html>