<?php
function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

$daftarJurusan = [
    'Sistem Informasi',
    'Teknik Informatika',
    'Statistika'
];