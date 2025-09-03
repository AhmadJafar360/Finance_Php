<?php
// menghitung akumulasi keluarRp, saldoQty, dan saldoRp disetiap index.
$saldoawal = 100000;
$mutasi = array(
    (object)["tanggal"=>"2021-10-01","masuk"=>200000,"keluar"=>0,"saldo"=>0],
    (object)["tanggal"=>"2021-10-03","masuk"=>300000,"keluar"=>0,"saldo"=>0],
    (object)["tanggal"=>"2021-10-05","masuk"=>150000,"keluar"=>0,"saldo"=>0],
    (object)["tanggal"=>"2021-10-02","masuk"=>0,"keluar"=>100000,"saldo"=>0],
    (object)["tanggal"=>"2021-10-04","masuk"=>0,"keluar"=>150000,"saldo"=>0],
    (object)["tanggal"=>"2021-10-06","masuk"=>0,"keluar"=>50000,"saldo"=>0]
);

// Urutkan array berdasarkan tanggal
usort($mutasi, function($a, $b) {
    return strtotime($a->tanggal) - strtotime($b->tanggal);
});

// Hitung saldo akumulasi
$saldo = $saldoawal;
foreach ($mutasi as $row) {
    $saldo += $row->masuk;
    $saldo -= $row->keluar;
    $row->saldo = $saldo; // update saldo di setiap object
}

// Cetak hasil
echo "Saldo Awal: " . $saldoawal . PHP_EOL;
foreach ($mutasi as $row) {
    echo $row->tanggal . " | Masuk: " . $row->masuk . " | Keluar: " . $row->keluar . " | Saldo: " . $row->saldo . PHP_EOL;
}
