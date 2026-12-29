<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelrouting extends Model
{
    public function getMenus(string $location, string $source, string $active): array
    {
        $query = <<<'SQL'
            SELECT
                A.MODULES_ID,
                A.MODULES_NAME,
                A.MODULES_VERSION,
                A.MODULES_HEADER_ID,
                A.PACKAGE,
                A.DEF_CONTROLLER,
                A.PARENT,
                A.ICON,
                A.URUT
            FROM SR01_GEN_MODULES_MS A
            WHERE A.LOKASI_ID = ?
                AND A.AKTIF = ?
                AND A.SOURCECODE = ?
            ORDER BY A.URUT, A.MODULES_ID
            SQL;

        $bindings = [$location, $active, $source];
        $recordset = $this->db->query($query, $bindings);
        if ($recordset === false) {
            throw new \RuntimeException('Query menu gagal.');
        }

        return $recordset->getResultArray();
    }
}
