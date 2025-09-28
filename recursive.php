<?php
function tampilHaloDunia($n){
    if ($n > 0){
        echo "Halo dunia! <br>";
        tampilHaloDunia($n - 1);
    }
}
tampilHaloDunia(4);
?>
<?php
for ($i=1; $i <=25;$i++){
    echo "Perulangan ke-{$i} <br>";
}
?>
<?php
function tampilAngka (int $jumlah, int $indeks = 1){
    echo "Perulangan ke-{$indeks} <br>";
    if ($indeks < $jumlah){
        tampilAngka($jumlah, $indeks + 1);
    }
}
tampilAngka(20);
?>

