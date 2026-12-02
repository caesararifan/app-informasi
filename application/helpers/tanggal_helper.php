<?php
defined('BASEPATH') or exit('No direct script access allowed');

function _hijri_to_jd($year, $month, $day)
{
    return $day
        + (int) ceil(29.5 * ($month - 1))
        + ($year - 1) * 354
        + (int) floor((3 + 11 * $year) / 30)
        + 1948440 - 1;
}

function _jd_to_gregorian($jd)
{
    $l = $jd + 68569;
    $n = (int) floor((4 * $l) / 146097);
    $l = $l - (int) floor((146097 * $n + 3) / 4);
    $i = (int) floor((4000 * ($l + 1)) / 1461001);
    $l = $l - (int) floor((1461 * $i) / 4) + 31;
    $j = (int) floor((80 * $l) / 2447);
    $day = $l - (int) floor((2447 * $j) / 80);
    $l = (int) floor($j / 11);
    $month = $j + 2 - (12 * $l);
    $year = 100 * ($n - 49) + $i + $l;

    return sprintf('%04d-%02d-%02d', $year, $month, $day);
}

function tanggal_idul_adha($dariTanggal = null)
{
    if ($dariTanggal === null) {
        $dariTanggal = date('Y-m-d');
    }
    $tsAcuan = strtotime($dariTanggal);
    $tahunMasehi = (int) date('Y', $tsAcuan);

    $estimasi = (int) ceil(($tahunMasehi - 622) * (33 / 32));

    $kandidat = [];
    for ($h = $estimasi - 2; $h <= $estimasi + 2; $h++) {
        $jd = _hijri_to_jd($h, 12, 10); // 10 Dzulhijjah
        $tanggal = _jd_to_gregorian($jd);
        if (strtotime($tanggal) >= $tsAcuan) {
            $kandidat[] = $tanggal;
        }
    }

    sort($kandidat);
    return $kandidat[0] ?? null;
}