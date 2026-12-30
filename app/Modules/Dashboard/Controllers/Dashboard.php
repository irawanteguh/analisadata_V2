<?php

namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;
use App\Modules\Dashboard\Models\Modeldashboard;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $contents = view('App\Modules\Dashboard\Views\v_dashboard', ['dashboardRowsUrl' => site_url('dashboard/dashboard/rows')]);

        return view('Template/light-aside', ['contents' => $contents]);
    }

    public function rows()
    {
        $this->response->setHeader('Cache-Control', 'no-store');
        // The project has no RBAC yet. Do not expose episode rows beyond local development.
        if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Akses data memerlukan otorisasi aplikasi.']);
        }
        $year = filter_var($this->request->getGet('year'), FILTER_VALIDATE_INT);
        $dataset = strtoupper((string) $this->request->getGet('dataset'));
        $currentYear = (int) (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('Y');
        if ($year === false || $year < 2015 || $year > $currentYear || !in_array($dataset, ['IGD', 'RI', 'RJ'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['message' => 'Parameter periode tidak valid.']);
        }
        $start = sprintf('%04d-01-01', $year);
        $end = sprintf('%04d-01-01', $year + 1);
        try {
            $model = new Modeldashboard();
            if ($dataset === 'IGD') {
                $rows = $model->getIgdRows('001', $start, $end);
            } elseif ($dataset === 'RI') {
                $rows = $model->getRiRows('001', $start, $end);
            } else {
                $rows = $model->getRjRows('001', $start, $end);
            }
            // Send row records without building the annual result in PHP memory.
            $this->response->setContentType('application/x-ndjson')->setHeader('X-Accel-Buffering', 'no')->sendHeaders();
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            $count = 0;
            foreach ($rows as $row) {
                echo json_encode(['row' => $row], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
                if (++$count % 500 === 0) {
                    flush();
                }
            }
            echo json_encode(['done' => true, 'year' => $year, 'dataset' => $dataset, 'count' => $count], JSON_THROW_ON_ERROR) . "\n";
            exit;
        } catch (\Throwable $exception) {
            log_message('error', 'Dashboard row query failed. Exception type: {type}', ['type' => get_class($exception)]);
            if (headers_sent()) {
                echo json_encode(['error' => 'Data kunjungan belum dapat dimuat.']) . "\n";
                exit;
            }
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Data kunjungan belum dapat dimuat.']);
        }
    }
}
