<?php
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

function tentukanGrade($rata) {
    if ($rata >= 85) {
        return "A";
    } elseif ($rata >= 75) {
        return "B";
    } elseif ($rata >= 65) {
        return "C";
    } elseif ($rata >= 55) {
        return "D";
    } else {
        return "E";
    }
}

$siswa = [
    "Raka"  => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya"  => [72, 68, 80]
];

$totalRataKelas = 0;
$nilaiTertinggi = 0;
$siswaTertinggi = "";

foreach ($siswa as $nama => $nilai) {
    $rata = hitungRata($nilai);
    $grade = tentukanGrade($rata);
    $status = ($rata >= 75) ? "Lulus" : "Belum Lulus";
    
    echo "$nama | " . number_format($rata, 2) . " | $grade | $status<br>";
    
    $totalRataKelas += $rata;
    
    if ($rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $siswaTertinggi = $nama;
    }
}

$rataKelas = $totalRataKelas / count($siswa);

echo "Rata-rata kelas: " . number_format($rataKelas, 2) . "<br>";
echo "Tertinggi: $siswaTertinggi (" . number_format($nilaiTertinggi, 2) . ")";
?>