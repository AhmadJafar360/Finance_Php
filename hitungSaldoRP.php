<?php
function hitungKartuStok($saldoAwalQty, $saldoAwalRp, $kartuStok) {
    // 1. Urutkan array berdasarkan tanggal
    usort($kartuStok, function($a, $b) {
        return strtotime($a->tanggal) - strtotime($b->tanggal);
    });

    // 2. Inisialisasi saldo awal
    $saldoQty = $saldoAwalQty;
    $saldoRp  = $saldoAwalRp;

    // 3. Hitung akumulasi tiap baris
    foreach ($kartuStok as $row) {
        // Hitung keluarRp berdasarkan saldo sebelumnya
        if ($row->keluar > 0 && $saldoQty > 0) {
            $hargaRata2 = $saldoRp / $saldoQty; // average cost
            $row->keluarRp = $hargaRata2 * $row->keluar;
        } else {
            $row->keluarRp = 0;
        }

        // Update saldo
        $saldoQty = $saldoQty + $row->masuk - $row->keluar;
        $saldoRp  = $saldoRp + $row->masukRp - $row->keluarRp;

        $row->saldoQty = $saldoQty;
        $row->saldoRp  = $saldoRp;
    }

    return $kartuStok;
}

// --- Contoh Pemakaian ---
$saldoAwalStok   = 0;
$saldoAwalStokRp = 0;
$kartuStok = array(
    (object)["tanggal"=>"2021-10-01","masuk"=>10,"keluar"=>0,"saldoQty"=>0,"masukRp"=>10000,"keluarRp"=>0,"saldoRp"=>0],
    (object)["tanggal"=>"2021-10-03","masuk"=>45,"keluar"=>0,"saldoQty"=>0,"masukRp"=>36000,"keluarRp"=>0,"saldoRp"=>0],
    (object)["tanggal"=>"2021-10-05","masuk"=>40,"keluar"=>0,"saldoQty"=>0,"masukRp"=>35000,"keluarRp"=>0,"saldoRp"=>0],
    (object)["tanggal"=>"2021-10-02","masuk"=>0,"keluar"=>5,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
    (object)["tanggal"=>"2021-10-04","masuk"=>0,"keluar"=>40,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
    (object)["tanggal"=>"2021-10-06","masuk"=>0,"keluar"=>35,"saldoQty"=>0,"masukRp"=>0,"keluarRp"=>0,"saldoRp"=>0],
);

$hasil = hitungKartuStok($saldoAwalStok, $saldoAwalStokRp, $kartuStok);

// Cetak hasil
echo "Saldo Awal: Qty=$saldoAwalStok | Rp=$saldoAwalStokRp\n";
foreach ($hasil as $row) {
    echo $row->tanggal
        ." | Masuk: ".$row->masuk." (Rp ".$row->masukRp.")"
        ." | Keluar: ".$row->keluar." (Rp ".$row->keluarRp.")"
        ." | SaldoQty: ".$row->saldoQty." | SaldoRp: ".$row->saldoRp."\n";
}
