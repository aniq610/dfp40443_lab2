<?php
declare(strict_types=1);

const LULUS = 50;
$markah = [78, 45, 90];
$pelajar = ['nama' => 'Aisyah', 'aktif' => true];

var_dump('5' == 5);   // true: nilai sahaja
var_dump('5' === 5);  // false: nilai dan jenis

echo '<h1>Keputusan ' . htmlspecialchars($pelajar['nama']) . '</h1>';
foreach ($markah as $i => $m) {
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal';
    echo 'Ujian ' . ($i + 1) . ': ' . $m . ' (' . $gred . ')<br>';
}

// Pass-by-value: nilai asal kekal
function tambah(int $n, int $bonus = 5): int
{
    return $n + $bonus;
}

// Pass-by-reference (&): nilai asal berubah
function naikkan(int &$n, int $bonus = 5): void
{
    $n += $bonus;
}

$a = 70;
echo 'tambah(): ' . tambah($a) . ', a = ' . $a . '<br>'; // 75, a = 70
naikkan($a);
echo 'naikkan(): a = ' . $a . '<br>'; // a = 75