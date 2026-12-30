<?php

namespace App\Modules\Dashboard\Models;

use CodeIgniter\Model;

class Modeldashboard extends Model
{
    public function getIgdRows(string $location, string $start, string $end): \Generator
    {
        $query = <<<'SQL'
            SELECT
                'IGD' AS DATASET,
                1 AS IS_IGD,
                TO_CHAR(A.TGL_MASUK, 'MM') AS BULAN,
                A.JENIS_EPISODE,
                A.REKANAN_ID,
                A.DOKTER_ID,
                (SELECT UPPER(B.NAMA) FROM SR01_KEU_REKANAN_MS B WHERE B.REKANAN_ID = A.REKANAN_ID) AS PROVIDER,
                (SELECT UPPER(B.NAMA) FROM SR01_MED_DOKTER_MS B WHERE B.DOKTER_ID = A.DOKTER_ID) AS NAMADOKTER,
                (SELECT B.KOLEGIUM FROM SR01_RMN_KOLEGIUM_MS B WHERE B.KOLEGIUM_ID = (SELECT C.KOLEGIUM_ID FROM SR01_RMN_DOKTER_MS C WHERE C.DOKTER_ID = A.DOKTER_ID)) AS KOLEGIUM
            FROM SR01_KEU_EPISODE A
            WHERE A.LOKASI_ID = ?
                AND A.AKTIF = '1'
                AND A.STATUS_EPISODE <> '99'
                AND A.TGL_MASUK >= TO_DATE(?, 'YYYY-MM-DD')
                AND A.TGL_MASUK < TO_DATE(?, 'YYYY-MM-DD')
                AND (
                    (A.JENIS_EPISODE = 'O' AND A.POLI_ID = 'UGD01')
                    OR (A.JENIS_EPISODE = 'I' AND EXISTS (
                        SELECT 1
                        FROM SR01_PASIEN_IGD B
                        WHERE B.PASIEN_ID = A.PASIEN_ID
                            AND B.EPISODE_ID = A.EPISODE_ID
                    ))
                )
            SQL;

        $bindings = [$location, $start, $end];
        $recordset = $this->db->query($query, $bindings);
        if ($recordset === false) {
            throw new \RuntimeException('Query baris getIgdRows gagal.');
        }

        try {
            while (($row = $recordset->getUnbufferedRow('array')) !== null && $row !== false) {
                yield $row;
            }
        } finally {
            $recordset->freeResult();
        }
    }

    public function getRiRows(string $location, string $start, string $end): \Generator
    {
        $query = <<<'SQL'
            SELECT
                'RI' AS DATASET,
                0 AS IS_IGD,
                TO_CHAR(A.TGL_MASUK, 'MM') AS BULAN,
                A.JENIS_EPISODE,
                A.REKANAN_ID,
                A.DOKTER_ID,
                (SELECT UPPER(B.NAMA) FROM SR01_KEU_REKANAN_MS B WHERE B.REKANAN_ID = A.REKANAN_ID) AS PROVIDER,
                (SELECT UPPER(B.NAMA) FROM SR01_MED_DOKTER_MS B WHERE B.DOKTER_ID = A.DOKTER_ID) AS NAMADOKTER,
                (SELECT B.KOLEGIUM FROM SR01_RMN_KOLEGIUM_MS B WHERE B.KOLEGIUM_ID = (SELECT C.KOLEGIUM_ID FROM SR01_RMN_DOKTER_MS C WHERE C.DOKTER_ID = A.DOKTER_ID)) AS KOLEGIUM
            FROM SR01_KEU_EPISODE A
            WHERE A.LOKASI_ID = ?
                AND A.AKTIF = '1'
                AND A.STATUS_EPISODE <> '99'
                AND A.TGL_MASUK >= TO_DATE(?, 'YYYY-MM-DD')
                AND A.TGL_MASUK < TO_DATE(?, 'YYYY-MM-DD')
                AND A.JENIS_EPISODE = 'I'
            SQL;

        $bindings = [$location, $start, $end];
        $recordset = $this->db->query($query, $bindings);
        if ($recordset === false) {
            throw new \RuntimeException('Query baris getRiRows gagal.');
        }

        try {
            while (($row = $recordset->getUnbufferedRow('array')) !== null && $row !== false) {
                yield $row;
            }
        } finally {
            $recordset->freeResult();
        }
    }

    public function getRjRows(string $location, string $start, string $end): \Generator
    {
        $query = <<<'SQL'
            SELECT
                'RJ' AS DATASET,
                TO_CHAR(A.TGL_MASUK, 'MM') AS BULAN,
                A.JENIS_EPISODE,
                A.POLI_ID,
                A.REKANAN_ID,
                A.DOKTER_ID,
                ROW_NUMBER() OVER (PARTITION BY A.PASIEN_ID, A.EPISODE_ID, A.POLI_ID, TO_CHAR(A.TGL_MASUK, 'MM') ORDER BY A.ROWID) AS DISABILITY_ROW,

                (SELECT B.KETERANGAN FROM SR01_MED_POLI_MS B WHERE B.POLI_ID = A.POLI_ID AND B.AKTIF = '1') AS POLIKLINIK,
                (SELECT B.NAMA FROM SR01_KEU_REKANAN_MS B WHERE B.REKANAN_ID = A.REKANAN_ID) AS PROVIDER,
                (SELECT UPPER(B.NAMA) FROM SR01_MED_DOKTER_MS B WHERE B.DOKTER_ID = A.DOKTER_ID) AS NAMADOKTER,
                (SELECT B.KOLEGIUM FROM SR01_RMN_KOLEGIUM_MS B WHERE B.KOLEGIUM_ID = (SELECT C.KOLEGIUM_ID FROM SR01_RMN_DOKTER_MS C WHERE C.DOKTER_ID = A.DOKTER_ID)) AS KOLEGIUM,
                0 AS IS_IGD,
                1 AS IS_RJ,
                CASE WHEN A.POLI_ID = 'MEDIC0000000000' THEN 1 ELSE 0 END AS IS_MCU,
                CASE WHEN A.JENIS_EPISODE = 'O' AND EXISTS (
                    SELECT 1
                    FROM WEB_CO_REGISTRASI_ONLINE_HD B
                    WHERE B.AKTIF = '1'
                        AND B.IS_EXE = 'Y'
                        AND B.PASIEN_ID = A.PASIEN_ID
                        AND B.EPISODE_ID = A.EPISODE_ID
                ) THEN 1 ELSE 0 END AS IS_EXE_REG,
                CASE WHEN A.JENIS_EPISODE = 'O' AND EXISTS (
                    SELECT 1
                    FROM SR01_KEU_TRANSCTR_IT B
                    INNER JOIN SR01_SYS_PARAMETER C
                        ON C.NILAI = B.LAYAN_ID
                    WHERE B.LOKASI_ID = A.LOKASI_ID
                        AND B.AKTIF = '1'
                        AND B.PASIEN_ID = A.PASIEN_ID
                        AND B.EPISODE_ID = A.EPISODE_ID
                        AND C.PARAM_ID IN ('ADMEXE001', 'ADMEXE002', 'ADMEXE003', 'ADMEXE004', 'ADMEXE005', 'ADMEXE006', 'ADMEXE007', 'ADMEXE008', 'ADMEXE009', 'ADMEXE010')
                ) THEN 1 ELSE 0 END AS IS_EXE_TRX,
                CASE WHEN A.JENIS_EPISODE = 'O' AND EXISTS (
                    SELECT 1
                    FROM SR01_GEN_PASIEN_MS B
                    WHERE B.PASIEN_ID = A.PASIEN_ID
                        AND B.AKTIF = '1'
                        AND B.DISABILITAS = 'Y'
                ) THEN 1 ELSE 0 END AS IS_DISABILITY,
                CASE WHEN A.JENIS_EPISODE = 'O' AND A.POLI_ID = 'MEDIC0000000000' THEN NVL((
                    SELECT C.NAMA_LAYAN1
                    FROM SR01_KEU_LAYAN_MS C
                    WHERE C.LAYAN_ID = (
                        SELECT B.LAYAN_ID_MCU
                        FROM SR01_KEU_TRANSCTR_MCU B
                        WHERE B.LOKASI_ID = A.LOKASI_ID
                            AND B.AKTIF = '1'
                            AND B.PASIEN_ID = A.PASIEN_ID
                            AND B.EPISODE_ID = A.EPISODE_ID
                            AND EXISTS (
                                SELECT 1
                                FROM SR01_KEU_LAYAN_MS D
                                WHERE D.LAYAN_ID = B.LAYAN_ID_MCU
                                    AND D.KATEGORI_ID = 'JKL-MCU'
                            )
                            AND ROWNUM = 1
                    )
                ), 'NON PAKET') ELSE NULL END AS NAMAPAKET
            FROM SR01_KEU_EPISODE A
            WHERE A.LOKASI_ID = ?
                AND A.AKTIF = '1'
                AND A.STATUS_EPISODE <> '99'
                AND A.JENIS_EPISODE = 'O'
                AND A.POLI_ID NOT IN ('APS', 'APS L0000000001', 'APS R0000000001', 'UGD01', 'UGD02', 'RUJUKANLUAR')
                AND A.TGL_MASUK >= TO_DATE(?, 'YYYY-MM-DD')
                AND A.TGL_MASUK < TO_DATE(?, 'YYYY-MM-DD')
                AND (A.POLI_ID IN ('POLIFISIO', 'POLIFISOKUP', 'POLIFISWICARA', 'HEMOD0000000000', 'CAPD0000000001')
                    OR EXISTS (
                        SELECT 1
                        FROM SR01_MED_PRWT_TR B
                        WHERE B.LOKASI_ID = A.LOKASI_ID
                            AND B.AKTIF = '1'
                            AND B.DONE_STATUS = '01'
                            AND B.STATUS = '1'
                            AND B.PASIEN_ID = A.PASIEN_ID
                            AND B.EPISODE_ID = A.EPISODE_ID
                    ))
            SQL;

        $bindings = [$location, $start, $end];
        $recordset = $this->db->query($query, $bindings);
        if ($recordset === false) {
            throw new \RuntimeException('Query baris getRjRows gagal.');
        }

        try {
            while (($row = $recordset->getUnbufferedRow('array')) !== null && $row !== false) {
                yield $row;
            }
        } finally {
            $recordset->freeResult();
        }
    }
}
