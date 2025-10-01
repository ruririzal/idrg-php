<?php
/**
 * Mapping Cara Masuk untuk E-Klaim Web Service
 * File helper untuk konversi cara masuk sesuai standar E-Klaim
 * Compatible with PHP 5.4+
 */

/**
 * Fungsi untuk mendapatkan mapping lengkap cara masuk
 * @return array Mapping lengkap cara masuk
 */
function getCaraMasukMapping() {
    return array(
        'gp' => array(
            'code' => 'gp',
            'description' => 'Rujukan FKTP',
            'display_name' => 'Rujukan FKTP'
        ),
        'hosp-trans' => array(
            'code' => 'hosp-trans',
            'description' => 'Rujukan FKRTL',
            'display_name' => 'Rujukan FKRTL'
        ),
        'mp' => array(
            'code' => 'mp',
            'description' => 'Rujukan Spesialis',
            'display_name' => 'Rujukan Spesialis'
        ),
        'outp' => array(
            'code' => 'outp',
            'description' => 'Dari Rawat Jalan',
            'display_name' => 'Dari Rawat Jalan'
        ),
        'inp' => array(
            'code' => 'inp',
            'description' => 'Dari Rawat Inap',
            'display_name' => 'Dari Rawat Inap'
        ),
        'emd' => array(
            'code' => 'emd',
            'description' => 'Dari Rawat Darurat',
            'display_name' => 'Dari Rawat Darurat'
        ),
        'born' => array(
            'code' => 'born',
            'description' => 'Lahir di RS',
            'display_name' => 'Lahir di RS'
        ),
        'nursing' => array(
            'code' => 'nursing',
            'description' => 'Rujukan Panti Jompo',
            'display_name' => 'Rujukan Panti Jompo'
        ),
        'psych' => array(
            'code' => 'psych',
            'description' => 'Rujukan dari RS Jiwa',
            'display_name' => 'Rujukan dari RS Jiwa'
        ),
        'rehab' => array(
            'code' => 'rehab',
            'description' => 'Rujukan Fasilitas Rehab',
            'display_name' => 'Rujukan Fasilitas Rehab'
        ),
        'other' => array(
            'code' => 'other',
            'description' => 'Lain-lain',
            'display_name' => 'Lain-lain'
        )
    );
}

/**
 * Fungsi untuk mendapatkan kode cara masuk dari display name
 * @param string $displayName Nama tampilan cara masuk
 * @return string Kode cara masuk
 */
function getCaraMasukCode($displayName) {
    $mapping = getCaraMasukMapping();
    foreach ($mapping as $code => $data) {
        if ($data['display_name'] === $displayName) {
            return $code;
        }
    }
    return 'gp'; // Default ke Rujukan FKTP
}

/**
 * Fungsi untuk mendapatkan display name dari kode cara masuk
 * @param string $code Kode cara masuk
 * @return string Nama tampilan cara masuk
 */
function getCaraMasukDisplayName($code) {
    $mapping = getCaraMasukMapping();
    if (isset($mapping[$code]['display_name'])) {
        return $mapping[$code]['display_name'];
    }
    return 'Rujukan FKTP';
}

/**
 * Fungsi untuk mendapatkan deskripsi cara masuk dari kode
 * @param string $code Kode cara masuk
 * @return string Deskripsi cara masuk
 */
function getCaraMasukDescription($code) {
    $mapping = getCaraMasukMapping();
    if (isset($mapping[$code]['description'])) {
        return $mapping[$code]['description'];
    }
    return 'Rujukan FKTP';
}

/**
 * Fungsi untuk mendapatkan semua opsi cara masuk untuk dropdown
 * @return array Array opsi cara masuk
 */
function getCaraMasukOptions() {
    $options = array();
    $mapping = getCaraMasukMapping();
    foreach ($mapping as $code => $data) {
        $options[] = array(
            'value' => $code,
            'label' => $data['display_name'],
            'description' => $data['description']
        );
    }
    return $options;
}

/**
 * Fungsi untuk validasi kode cara masuk
 * @param string $code Kode cara masuk
 * @return bool True jika valid, false jika tidak
 */
function isValidCaraMasukCode($code) {
    $mapping = getCaraMasukMapping();
    return array_key_exists($code, $mapping);
}
