<?php
function hitungPajak($total, $persenPajak) {
    $netSales = $total / (1 + $persenPajak/100);
    $pajakRp  = $total - $netSales;

    return [
        "net_sales" => round($netSales, 2),
        "pajak_rp"  => round($pajakRp, 2)
    ];
}

// Contoh
print_r(hitungPajak(22000, 10));