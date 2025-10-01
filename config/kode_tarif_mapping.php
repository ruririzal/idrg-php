<?php
/**
 * Mapping Kode Tarif INA-CBG
 * Berdasarkan kelas rumah sakit dan kepemilikannya
 * Compatible with PHP 5.4+
 */

/**
 * Get kode tarif mapping array
 * @return array
 */
function getKodeTarifMapping() {
    return array(
        'AP' => 'TARIF RS KELAS A PEMERINTAH',
        'AS' => 'TARIF RS KELAS A SWASTA',
        'BP' => 'TARIF RS KELAS B PEMERINTAH',
        'BS' => 'TARIF RS KELAS B SWASTA',
        'CP' => 'TARIF RS KELAS C PEMERINTAH',
        'CS' => 'TARIF RS KELAS C SWASTA',
        'DP' => 'TARIF RS KELAS D PEMERINTAH',
        'DS' => 'TARIF RS KELAS D SWASTA',
        'RSCM' => 'TARIF RSUPN CIPTO MANGUNKUSUMO',
        'RSJP' => 'TARIF RSJPD HARAPAN KITA',
        'RSD' => 'TARIF RS KANKER DHARMAIS',
        'RSAB' => 'TARIF RSAB HARAPAN KITA'
    );
}

/**
 * Get kode tarif description by code
 * @param string $code
 * @return string
 */
function getKodeTarifDescription($code) {
    $mapping = getKodeTarifMapping();
    if (isset($mapping[$code])) {
        return $mapping[$code];
    }
    return 'TARIF RS KELAS A PEMERINTAH';
}

/**
 * Get kode tarif code by description
 * @param string $description
 * @return string
 */
function getKodeTarifCode($description) {
    $mapping = getKodeTarifMapping();
    $codeMap = array_flip($mapping);
    if (isset($codeMap[$description])) {
        return $codeMap[$description];
    }
    return 'AP';
}

/**
 * Get all kode tarif options for dropdown
 * @return array
 */
function getKodeTarifOptions() {
    $options = array();
    $mapping = getKodeTarifMapping();
    foreach ($mapping as $code => $description) {
        $options[] = array(
            'value' => $code,
            'text' => $code . ' - ' . $description
        );
    }
    return $options;
}

/**
 * Check if kode tarif is valid
 * @param string $code
 * @return bool
 */
function isValidKodeTarif($code) {
    $mapping = getKodeTarifMapping();
    return array_key_exists($code, $mapping);
}

/**
 * Get default kode tarif
 * @return string
 */
function getDefaultKodeTarif() {
    return 'AP'; // Default to TARIF RS KELAS A PEMERINTAH
}

/**
 * Get kode tarif by kelas and kepemilikan
 * @param string $kelas (A, B, C, D)
 * @param string $kepemilikan (PEMERINTAH, SWASTA)
 * @return string
 */
function getKodeTarifByKelasKepemilikan($kelas, $kepemilikan) {
    $kelas = strtoupper($kelas);
    $kepemilikan = strtoupper($kepemilikan);

    if ($kepemilikan === 'PEMERINTAH') {
        $suffix = 'P';
    } elseif ($kepemilikan === 'SWASTA') {
        $suffix = 'S';
    } else {
        return getDefaultKodeTarif();
    }

    $code = $kelas . $suffix;

    return isValidKodeTarif($code) ? $code : getDefaultKodeTarif();
}

/**
 * Get kelas and kepemilikan from kode tarif
 * @param string $code
 * @return array
 */
function getKelasKepemilikanFromKodeTarif($code) {
    if (!isValidKodeTarif($code)) {
        return array('kelas' => 'A', 'kepemilikan' => 'PEMERINTAH');
    }

    $kelas = substr($code, 0, 1);
    $suffix = substr($code, 1, 1);

    $kepemilikan = ($suffix === 'P') ? 'PEMERINTAH' : 'SWASTA';

    return array(
        'kelas' => $kelas,
        'kepemilikan' => $kepemilikan
    );
}
?>