<?php
require 'db.php';
session_start();
header('Content-Type: application/json; charset=utf-8');
$id = $_SESSION['id'];
function rep($ok, $msg) { echo json_encode(['ok' => $ok, 'msg' => $msg]); exit; }
$p = explode('.', trim($_POST['t'] ?? ''));
if (count($p) !== 3) rep(false, "QR invalide.");
[$sid, $slot, $sig] = [(int)$p[0], (int)$p[1], $p[2]];
$s = q1("SELECT s.id_s, s.code FROM siences s JOIN etudiant e ON e.id_group=s.id_group WHERE s.id_s=$sid AND e.id_e='$id'  AND  s.dat=CURDATE()") ?? null;
$d = intdiv(time(), 30) - $slot;           
if (!$s || $d < 0 || $d > 1 || !hash_equals(hach($s[0], $s[1], $slot), $sig))
    rep(false, "QR invalide ou expiré.");
q("UPDATE presence SET pre='p' WHERE id_e='$id' AND id_s=$sid");
rep(true, "Présence enregistrée." );
