<?php
require 'db.php';
session_start();
header('Content-Type: application/json');
$c=$_SESSION['id'];
$sid=(int)($_GET['s'] ?? 0) ;
$s = q1("SELECT id_s, code FROM siences WHERE id_s=$sid AND id_profseur='$c' AND dat=CURDATE()");
if (!$s) { echo json_encode(['t' => null]); exit; }
$slot = intdiv(time(), 30);
echo json_encode(['t' => $s[0] . '.' . $slot . '.' . hach($s[0], $s[1], $slot)]);
