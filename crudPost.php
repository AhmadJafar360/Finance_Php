<?php
function hitungDiskonBertingkat($totalSebelumDiskon, $discounts) {
    $totalDiskon = 0;
    $hargaBerjalan = $totalSebelumDiskon;

    foreach ($discounts as $d) {
        $persen = floatval($d['diskon']); // ambil persen
        $diskonRp = $hargaBerjalan * ($persen / 100); // hitung rupiah
        $totalDiskon += $diskonRp;
        $hargaBerjalan -= $diskonRp; // update harga setelah diskon
    }

    return [
        "total_diskon" => $totalDiskon,
        "total_harga_setelah_diskon" => $hargaBerjalan
    ];
}

print_r(hitungDiskonBertingkat(100000, [
    ["diskon" => 20],
    ["diskon" => 10]
]));

$routes->post('/hitung-share-ojol', 'Transaksi::hitungShareOjol');
