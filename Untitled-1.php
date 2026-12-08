
<?php
declare(strict_types=1);

// ======================================================
// LAB 5 - INHERITANCE DAN METHOD OVERRIDING
// Nama         : Aliya Monicha
// Mata Kuliah  : Pemrograman Berorientasi Objek
// ======================================================


// ======================================================
// 1. CLASS INDUK PEGAWAI
// ======================================================

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {
    }

    // Method untuk menghitung gaji
    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    // Method final, tidak dapat di-override
    final public function info(): string
    {
        return "Nama Pegawai: " . $this->nama .
               " | Gaji: Rp " . number_format($this->hitungGaji(), 0, ',', '.');
    }
}


// ======================================================
// 2. CLASS GURU
// ======================================================

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * 50000);
    }
}


// ======================================================
// 3. CLASS STAF
// ======================================================

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}


// ======================================================
// 4. CLASS HONORER
// ======================================================

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, $gajiPerJam);
    }

    // Override method hitungGaji()
    public function hitungGaji(): float
    {
        return parent::hitungGaji() * $this->jamKerja;
    }
}


// ======================================================
// 5. CLASS SEKOLAH (KOMPOSISI)
// ======================================================

class Sekolah
{
    private array $daftarPegawai = [];

    // Menambahkan pegawai ke dalam sekolah
    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    // Menghitung total seluruh gaji pegawai
    public function totalGaji(): float
    {
        $total = 0;

        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    // Menampilkan seluruh informasi pegawai
    public function tampilkanPegawai(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . PHP_EOL;
        }
    }
}


// ======================================================
// 6. PENGUJIAN PROGRAM
// ======================================================

// Membuat objek pegawai
$guru = new Guru("Aliya", 3000000, 20);
$staf = new Staf("Andi", 2500000, 500000);
$honorer = new Honorer("Budi", 50000, 80);

// Membuat objek sekolah
$sekolah = new Sekolah();

// Menambahkan pegawai
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan data pegawai
echo "========== DATA PEGAWAI ==========" . PHP_EOL;

$sekolah->tampilkanPegawai();

// Menampilkan total gaji
echo "==================================" . PHP_EOL;

echo "Total Gaji Seluruh Pegawai: Rp " .
    number_format($sekolah->totalGaji(), 0, ',', '.') .
    PHP_EOL;


// ======================================================
// 7. PENGUJIAN METHOD FINAL
// ======================================================

// Method info() tidak dapat di-override karena final.
// Jika method info() dibuat kembali di class Guru,
// PHP akan menghasilkan Fatal Error:
//
// Cannot override final method Pegawai::info()

?>
