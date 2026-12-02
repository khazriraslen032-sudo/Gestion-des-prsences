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
    <title>enregistrement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header></header>
    <main>
        <section class="box">
            <h2>Marquer ma présence</h2>
            <p id="msg" class="mut">Scannez le QR affiché dans la salle.</p>
            <div id="reader" style="width:100%"></div>
            <p><button id="go" type="button">Ouvrir la caméra</button></p>
        </section>
    </main>
  <footer></footer>
  <script src="https://unpkg.com/html5-qrcode@2.3.8"></script>
  <script>
const msg = document.getElementById('msg');
const go = document.getElementById('go');
if (go) go.onclick = async () => {
  const sc = new Html5Qrcode('reader');
  let envoi = false;
  try {
    await sc.start({ facingMode: 'environment' }, { fps: 10, qrbox: 220 }, async (txt) => {
      if (envoi) return;                      
      envoi = true;
      try {
        const r = await (await fetch('scan.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: 't=' + encodeURIComponent(txt)
        })).json();
        msg.textContent = r.msg;
        msg.className = r.ok ? 'okm' : 'err';
        if (r.ok) { await sc.stop(); setTimeout(() => location.reload(), 1500); return; }
      } catch (e) { msg.textContent = 'Erreur réseau.'; msg.className = 'err'; }
      setTimeout(() => envoi = false, 2000);
    });
  } catch (e) {
    msg.textContent = "Caméra inaccessible : autorisez-la, et utilisez https.";
    msg.className = 'err';
  }
};
</script>
</body>
</html>
