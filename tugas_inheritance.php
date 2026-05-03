<?php
// 1. Class Induk (Sesuai dgn Inheritance)
class Employee {
    public $nama;
    public $gajiPokok;
    public $lamaKerja;

    // Fungsi untuk mengisi data awal
    function setData($nama, $gaji, $lama) {
        $this->nama = $nama;
        $this->gajiPokok = $gaji;
        $this->lamaKerja = $lama;
    }
}

// 2. Class Programmer (Soal Nomor 1)
class Programmer extends Employee {
    // Overriding method 
    function hitungGaji() {
        $persenBonus = 0;
        
        // Logika: 1-10 thn (1%), >10 thn (2%)
        if ($this->lamaKerja >= 1 && $this->lamaKerja <= 10) {
            $persenBonus = 0.01 * $this->lamaKerja;
        } else if ($this->lamaKerja > 10) {
            $persenBonus = 0.02 * $this->lamaKerja;
        }
        
        return $this->gajiPokok + ($this->gajiPokok * $persenBonus);
    }
}

// 3. Class Direktur (Soal Nomor 2)
class Direktur extends Employee {
    function hitungGaji() {
        // Logika: Bonus 0.5 dan Tunjangan 0.1
        $bonus = 0.5 * $this->lamaKerja;
        $tunjangan = 0.1 * $this->lamaKerja;
        
        return $this->gajiPokok + ($this->gajiPokok * ($bonus + $tunjangan));
    }
}

// 4. Class Pegawai Mingguan (Soal Nomor 3)
class PegawaiMingguan extends Employee {
    public $hargaBarang;
    public $stockBarang;
    public $totalPenjualan;

    function hitungGaji() {
        // Target 70% dari stock
        $target = 0.7 * $this->stockBarang;
        
        // Cek apakah penjualan melampaui target
        if ($this->totalPenjualan > $target) {
            $persenBonus = 0.1; // Bonus 10%
        } else {
            $persenBonus = 0.03; // Bonus 3%
        }
        
        $tambahanGaji = $persenBonus * $this->hargaBarang * $this->totalPenjualan;
        return $this->gajiPokok + $tambahanGaji;
    }
}

// -- 5. EKSEKUSI DATA --

// Objek Programmer
$p = new Programmer();
$p->setData("Mei", 5000000, 5);

// Objek Direktur
$d = new Direktur();
$d->setData("Musa", 10000000, 12);

// Objek Pegawai Mingguan
$m = new PegawaiMingguan();
$m->setData("Noya", 2000000, 2);
$m->hargaBarang = 50000; 
$m->stockBarang = 100; 
$m->totalPenjualan = 80; // Di atas 70% stock (Dapat bonus 10%)

?>

<!-- 6. TAMPILAN OUTPUT TABEL -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gaji Karyawan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 50px; background-color: #f0f2f5; }
        h2 { color: #333; text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
        th { background-color: #4A90E2; color: white; padding: 15px; text-align: left; text-transform: uppercase; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 15px; color: #444; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f9f9f9; }
        .nominal { font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

    <h2>Hasil - Object Oriented Programming (Inheritance)</h2>
    
    <table>
        <thead>
            <tr>
                <th>Jabatan</th>
                <th>Nama Karyawan</th>
                <th>Masa Kerja</th>
                <th>Total Gaji</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Programmer</td>
                <td><?php echo $p->nama; ?></td>
                <td><?php echo $p->lamaKerja; ?> Tahun</td>
                <td class="nominal">Rp <?php echo number_format($p->hitungGaji(), 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Direktur</td>
                <td><?php echo $d->nama; ?></td>
                <td><?php echo $d->lamaKerja; ?> Tahun</td>
                <td class="nominal">Rp <?php echo number_format($d->hitungGaji(), 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Pegawai Mingguan</td>
                <td><?php echo $m->nama; ?></td>
                <td><?php echo $m->lamaKerja; ?> Tahun</td>
                <td class="nominal">Rp <?php echo number_format($m->hitungGaji(), 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
