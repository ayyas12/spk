<?php
function getHotelData() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM hotel");
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function getBobot() {
    return [3, 5, 5, 4];
}

function hitungSAW($data, $bobot) {
    if (!$data || count($data) == 0) return [];
    $min = min(array_column($data, 'harga'));
    $max = [
        max(array_column($data, 'lokasi')),
        max(array_column($data, 'fasilitas')),
        max(array_column($data, 'kelas'))
    ];

    $result = [];
    foreach ($data as $item) {
        $norm = [
            $min / $item['harga'],
            $item['lokasi'] / $max[0],
            $item['fasilitas'] / $max[1],
            $item['kelas'] / $max[2],
        ];
        $nilai = 0;
        for ($i = 0; $i < count($bobot); $i++) {
            $nilai += $bobot[$i] * $norm[$i];
        }
        $result[] = ['nama' => $item['nama'], 'nilai' => round($nilai, 3)];
    }
    usort($result, fn($a, $b) => $b['nilai'] <=> $a['nilai']);
    return $result;
}

function hitungWP($data, $bobot) {
    if (!$data || count($data) == 0) return [];
    $result = [];
    $S = [];
    foreach ($data as $item) {
        $temp = pow($item['harga'], -$bobot[0]) *
                pow($item['lokasi'], $bobot[1]) *
                pow($item['fasilitas'], $bobot[2]) *
                pow($item['kelas'], $bobot[3]);
        $S[] = $temp;
    }
    $total = array_sum($S);
    for ($i = 0; $i < count($data); $i++) {
        $result[] = ['nama' => $data[$i]['nama'], 'nilai' => round($S[$i]/$total, 4)];
    }
    usort($result, fn($a, $b) => $b['nilai'] <=> $a['nilai']);
    return $result;
}

function hitungTOPSIS($data, $bobot) {
    if (!$data || count($data) == 0) return [];
    $result = [];
    $n = count($data);

    $sum = array_fill(0, 4, 0);
    foreach ($data as $d) {
        $sum[0] += pow($d['harga'], 2);
        $sum[1] += pow($d['lokasi'], 2);
        $sum[2] += pow($d['fasilitas'], 2);
        $sum[3] += pow($d['kelas'], 2);
    }

    $r = [];
    foreach ($data as $d) {
        $r[] = [
            $d['harga']/sqrt($sum[0]),
            $d['lokasi']/sqrt($sum[1]),
            $d['fasilitas']/sqrt($sum[2]),
            $d['kelas']/sqrt($sum[3]),
        ];
    }

    $y = [];
    foreach ($r as $row) {
        $y[] = array_map(fn($v, $w) => $v*$w, $row, $bobot);
    }

    $Aplus = [min(array_column($y, 0)), max(array_column($y, 1)), max(array_column($y, 2)), max(array_column($y, 3))];
    $Amin = [max(array_column($y, 0)), min(array_column($y, 1)), min(array_column($y, 2)), min(array_column($y, 3))];

    for ($i = 0; $i < $n; $i++) {
        $dPlus = sqrt(array_sum(array_map(fn($a, $b) => pow($a-$b, 2), $y[$i], $Aplus)));
        $dMin = sqrt(array_sum(array_map(fn($a, $b) => pow($a-$b, 2), $y[$i], $Amin)));
        $v = $dMin / ($dPlus + $dMin);
        $result[] = ['nama' => $data[$i]['nama'], 'nilai' => round($v, 3)];
    }
    usort($result, fn($a, $b) => $b['nilai'] <=> $a['nilai']);
    return $result;
}
?>
