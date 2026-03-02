 <?php

// ini adalah function untuk format rupiah
function formatRupiah($angka): string {
    return "Rp " . number_format(num: $angka, decimals: 0, decimal_separator: ',', thousands_separator: '.');
}

class BelanjaWarung {

    public $namaPembeli;
    public $namaBarang;
    public $hargaBarang;
    public $jumlahBeli;

    // ini adalah method untuk menghitung subtotal
    public function hitungSubtotal(): float|int {
        return $this->hargaBarang * $this->jumlahBeli;
    }

    // ini adalah method untuk menghitung diskon 10% jika subtotal > 100000
    public function hitungDiskon($subtotal): float|int {
        if($subtotal > 100000) {
            return $subtotal * 0.1; // diskon 10%
        }
        return 0; // jika tidak memenuhi syarat diskon
    }

    // ini adalah method untuk menghitung total bayar
    public function hitungTotal(): float|int {
        $subtotal = $this->hitungSubtotal();
        $diskon   = $this->hitungDiskon(subtotal: $subtotal);
        return $subtotal - $diskon;
    }
}

// array data belanja
$dataBelanja = [

    [
        "nama"   => "Budi",
        "barang" => "Gula 1 Kg",
        "harga"  => 65000,
        "jumlah" => 2
    ],

    [
        "nama"   => "Sinta",
        "barang" => "Minyak 1 L",
        "harga"  => 140000,
        "jumlah" => 1
    ],

    // DATA TAMBAHAN
    [
        "nama"   => "Andi",
        "barang" => "Beras 5 Kg",
        "harga"  => 75000,
        "jumlah" => 2
    ]

];

echo "<h2>TRANSAKSI 1</h2>";

$errors1 = [];

$nama = $dataBelanja[0]["nama"];
$barang =$dataBelanja[0]["barang"];
$harga =$dataBelanja[0]["harga"];
$jumlah =$dataBelanja[0]["jumlah"];

// validasi nama
if (empty ($nama)) {
    $errors1[] = "Nama pembeli tidak boleh kosong.";
}

// validasi harga
if ($harga <= 0) {
    $errors1[] = "Harga harus lebih dari 0.";
}

// validasi jumlah
if ($jumlah <= 0) {
    $errors1[] = "Jumlah beli harus lebih dari 0.";
}

if (!empty($errors1)) {

    foreach ($errors1 as $error) {
        echo $error . "<br>";
    }

} else {
    $belanja1 = new BelanjaWarung();
    $belanja1->namaPembeli = $nama;
    $belanja1->namaBarang  = $barang;
    $belanja1->hargaBarang = $harga;
    $belanja1->jumlahBeli  = $jumlah;

    $subtotal = $belanja1->hitungSubtotal();
    $diskon   = $belanja1->hitungDiskon(subtotal: $subtotal);
    $total    = $belanja1->hitungTotal();

    echo "Pembeli : $belanja1->namaPembeli<br>";
    echo "Barang  : $belanja1->namaBarang<br>";
    echo "Subtotal: " . formatRupiah(angka: $subtotal) . "<br>";
    echo "Diskon  : " . formatRupiah(angka: $diskon) . "<br>";
    echo "<b>Total Bayar: " . formatRupiah(angka: $total) . "</b><br><br>";
}

echo "<h2>TRANSAKSI 2</h2>";

$errors2 = [];

$nama   = $dataBelanja[1]["nama"];
$barang = $dataBelanja[1]["barang"];
$harga  = $dataBelanja[1]["harga"];
$jumlah = $dataBelanja[1]["jumlah"];

if (empty($nama)) {
    $errors2[] = "Nama pembeli tidak boleh kosong.";
}

if ($harga <= 0) {
    $errors2[] = "Harga harus lebih dari 0.";
}

if ($jumlah <= 0) {
    $errors2[] = "Jumlah beli harus lebih dari 0.";
}

if (!empty($errors2)) {

    foreach ($errors2 as $error) {
        echo $error . "<br>";
    }

} else {
    $belanja2 = new BelanjaWarung();
    $belanja2->namaPembeli = $nama;
    $belanja2->namaBarang = $barang;
    $belanja2->hargaBarang = $harga;
    $belanja2->jumlahBeli = $jumlah;

    $subtotal = $belanja2->hitungSubtotal();
    $diskon   = $belanja2->hitungDiskon(subtotal: $subtotal);
    $total    = $belanja2->hitungTotal();

    echo "Pembeli : $belanja2->namaPembeli<br>";
    echo "Barang  : $belanja2->namaBarang<br>";
    echo "Subtotal: " . formatRupiah(angka: $subtotal) . "<br>";
    echo "Diskon  : " . formatRupiah(angka: $diskon) . "<br>";
    echo "<b>Total Bayar: " . formatRupiah(angka: $total) . "</b><br><br>";
}

echo "<h2>TRANSAKSI 3</h2>";

$errors3 = [];

$nama   = $dataBelanja[2]["nama"];
$barang = $dataBelanja[2]["barang"];
$harga  = $dataBelanja[2]["harga"];
$jumlah = $dataBelanja[2]["jumlah"];

if (empty($nama)) {
    $errors3[] = "Nama pembeli tidak boleh kosong.";
}

if ($harga <= 0) {
    $errors3[] = "Harga harus lebih dari 0.";
}

if ($jumlah <= 0) {
    $errors3[] = "Jumlah beli harus lebih dari 0.";
}

if (!empty($errors3)) {

    foreach ($errors3 as $error) {
        echo $error . "<br>";
    }

} else {
    $belanja3 = new BelanjaWarung();
    $belanja3->namaPembeli = $nama;
    $belanja3->namaBarang = $barang;
    $belanja3->hargaBarang = $harga;
    $belanja3->jumlahBeli = $jumlah;

    $subtotal = $belanja3->hitungSubtotal();
    $diskon   = $belanja3->hitungDiskon(subtotal: $subtotal);
    $total    = $belanja3->hitungTotal();

    echo "Pembeli : $belanja3->namaPembeli<br>";
    echo "Barang  : $belanja3->namaBarang<br>";
    echo "Subtotal: " . formatRupiah(angka: $subtotal) . "<br>";
    echo "Diskon  : " . formatRupiah(angka: $diskon) . "<br>";
    echo "<b>Total Bayar: " . formatRupiah(angka: $total) . "</b><br><br>";
}

?>