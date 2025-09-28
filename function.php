<?php
function perkenalan1() {
    echo "Assalamualaikum, ";
    echo "Perkenalkan, nama saya Almarel</br>";
    echo "Senang berkenalan dengan Anda</br>";
}
?>
<?php
function perkenalan2($nama , $salam){
    echo $salam.", ";
    echo "Perkenalan, nama saya" .$nama."</br>";
    echo "Senang berkenalan dengan Anda</br>";
}
perkenalan2(" Hamdana","Haloo");
echo "<hr>";
$saya =  " Elok";
$ucapanSalam = "Selamat pagi";
perkenalan2($saya , $ucapanSalam);
?>
