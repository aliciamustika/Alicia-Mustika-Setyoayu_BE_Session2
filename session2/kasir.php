<?php
// data produk
$products = [
    ["kode" => "A001", "nama" => "Indomie Goreng", "harga" => 3500, "stok" => 100],
    ["kode" => "A002", "nama" => "Teh Botol Sosro", "harga" => 4000, "stok" => 50],
    ["kode" => "A003", "nama" => "Susu Ultra Milk", "harga" => 12000, "stok" => 30],
    ["kode" => "A004", "nama" => "Roti Tawar Sari Roti", "harga" => 15000, "stok" => 20],
    ["kode" => "A005", "nama" => "Minyak Goreng Bimoli 1L", "harga" => 18000, "stok" => 15]
];

// 1. Fungsi cari produk
function cariProduk($array_produk, $kode){
    foreach($array_produk as $produk){
        if($produk["kode"] == $kode){
            return $produk;
        }
    }
    return null;
}

// 2. Fungsi hitung subtotal
function hitungSubtotal($harga, $jumlah){
    return $harga * $jumlah;
}

// 3. Fungsi hitung diskon
function hitungDiskon($total) {
    if ($total >= 100000) {
        return ["nominal" => $total * 0.10, "persen" => 10];
    } elseif ($total >= 50000) {
        return ["nominal" => $total * 0.05, "persen" => 5];
    } else {
        return ["nominal" => 0, "persen" => 0];
    }
}

// 4. Fungsi hitung pajak dengan default parameter 11%
function hitungPajak($total, $persen = 11){
    return $total * ($persen / 100);
}

// 5. Fungsi kurangi stok
function kurangiStok(&$produk, $jumlah){
    $produk["stok"] -= $jumlah;
}

// 6. Fungsi format rupiah
function formatRupiah($angka){
    return "Rp " . number_format($angka, 0, ',', '.');
}

// 7. Fungsi buat struk belanja
function buatStruk($transaksi, &$array_produk){
    echo "==============================================\n";
    echo "             MINIMARKET SEJAHTERA             \n";
    echo "==============================================\n";
    echo "Tanggal: " .date("d F Y"). "\n\n";

    $subtotal = 0;
    $produk_dibeli = [];

    // Perulangan transaksi
    foreach($transaksi as $item){
        $produk = cariProduk($array_produk, $item["kode"]);
        if ($produk != null){
            $harga = $produk["harga"];
            $jumlah = $item["jumlah"];
            $total = hitungSubtotal($harga, $jumlah);
            echo $produk["nama"]. "\n";
            echo formatRupiah($harga). " x ". $jumlah. " = ". formatRupiah($total). "\n\n";
            $subtotal += $total;

            // kurangi stok produk
            foreach ($array_produk as $key => &$p){
                if ($p["kode"] == $item["kode"]){
                    kurangiStok($p, $jumlah);
                    $produk_dibeli[] = [
                        "nama" => $p["nama"],
                        "stok" => $p["stok"]
                    ];
                    break;
                }
            }
        } else {
            echo "Produk dengan kode " . $item["kode"] . " tidak ditemukan!\n\n";
        }
    }

    // Hitung diskon dan pajak
    $diskonData = hitungDiskon($subtotal);
    $diskon = $diskonData["nominal"];
    $persenDiskon = $diskonData["persen"]; 
    $setelah_diskon = $subtotal - $diskon;
    $pajak = hitungPajak($setelah_diskon);
    $total_bayar = $setelah_diskon + $pajak;

    // menampilkan ringkasan
    echo "----------------------------------------------\n";
    echo "Subtotal\t\t: ". formatRupiah($subtotal). "\n";
    if ($persenDiskon > 0) {
        echo "Diskon ($persenDiskon%)\t\t: ". formatRupiah($diskon). "\n";
    } else {
        echo "Diskon\t\t\t: Tidak ada\n";
    }    echo "Subtotal stl diskon\t: ". formatRupiah($setelah_diskon). "\n";
    echo "PPN (11%)\t\t: ". formatRupiah($pajak). "\n";
    echo "----------------------------------------------\n";
    echo "TOTAL BAYAR\t\t: ". formatRupiah($total_bayar). "\n";
    echo "==============================================\n\n";
    
    // menampilkan stok setelah transaksi hanya untuk produk yang dibeli
    echo "Status Stok Setelah Transaksi:\n";
    foreach($produk_dibeli as $pd){
        echo "- ". $pd["nama"]. ": ". $pd["stok"]. " pcs\n";
    }

    echo "=============================================\n";
    echo "      Terima kasih atas kunjungan Anda       \n";
    echo "=============================================\n";
}

// simulasi transaksi
$transaksi = [
    ["kode" => "A001", "jumlah" => 5],
    ["kode" => "A003", "jumlah" => 2],
    ["kode" => "A004", "jumlah" => 1],
];

// memanggil fungsi struk
buatStruk($transaksi, $products);
?>
