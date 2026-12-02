<?php 
$con=mysqli_connect("localhost", "your_user", "your_password", "your_database", 3306);
function q($req){
    global $con;
    return $res=mysqli_query($con, $req);

}
function q1($req){
    global $con;
    $res=mysqli_query($con, $req);
    return is_bool($res) ? $res : mysqli_fetch_row($res);

}
const SECRET = 'CHANGER';
function hach($id_s, $code, $slot) {
    return substr(hash_hmac('sha256', "$id_s|$code|$slot", SECRET), 0, 16);
}





?>
