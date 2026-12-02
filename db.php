<?php 
$con=mysqli_connect( "sql308.infinityfree.com", "if0_43455982", "I1HQSTfrd5Xa2D", "if0_43455982_projet", 3306);

function q($req){
    global $con;
    return $res=mysqli_query($con, $req);

}
function q1($req){
    global $con;
    $res=mysqli_query($con, $req);
    return is_bool($res) ? $res : mysqli_fetch_row($res);

}
const SECRET = '5a0faf306353e74726414b9a5b948d86ef75d6db28dc8ce3';
function hach($id_s, $code, $slot) {
    return substr(hash_hmac('sha256', "$id_s|$code|$slot", SECRET), 0, 16);
}





?>