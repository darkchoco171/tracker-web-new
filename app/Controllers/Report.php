<?php
namespace App\Controllers;

use App\Models\M_Report;
use App\Models\M_Task;
use Dompdf\Dompdf;

class Report extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) {
            // PERBAIKAN: Data dummy dilengkapi dengan 'report_id' agar tidak error
            $reports = [
                [
                    'report_id'   => 'GUEST-0001',
                    'title'       => 'Laporan Riwayat Tugas',
                    'report_type' => 'task_history',
                    'period'      => date('F Y'),
                    'file_name'   => 'Contoh_Laporan.pdf',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-2 days'))
                ],
                [
                    'report_id'   => 'GUEST-0002',
                    'title'       => 'Laporan Statistik',
                    'report_type' => 'productivity',
                    'period'      => date('F Y'),
                    'file_name'   => 'Contoh_Statistik.pdf',
                    'created_at'  => date('Y-m-d H:i:s', strtotime('-1 days'))
                ]
            ];
            return view('Backend/Report/list', ['reports' => $reports]);
        }
        
        $model = new M_Report();
        $user_id = session()->get('user_id');
        $reports = $model->getByUser($user_id);
        
        return view('Backend/Report/list', ['reports' => $reports]);
    }

    public function create()
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        
        // PERBAIKAN: Menghapus angka limit (10) karena model tidak menggunakan parameter limit
        $completedTasks = $taskModel->getCompletedTasks($user_id);
        $taskStats = $taskModel->getTaskStatsOptimized($user_id); // Menggunakan fungsi optimized
        
        return view('Backend/Report/form', [
            'completedTasks' => $completedTasks,
            'taskStats'      => $taskStats
        ]);
    }

    public function store()
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $model = new M_Report();
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        
        $taskStats = $taskModel->getTaskStatsOptimized($user_id);
        $completedTasks = $taskModel->getCompletedTasks($user_id);
        
        $data = [
            'report_id'    => $model->generateReportId(),
            'user_id'      => $user_id,
            'title'        => $this->request->getPost('title'),
            'report_type'  => $this->request->getPost('report_type'),
            'period'       => $this->request->getPost('period'),
            'file_name'    => $this->request->getPost('file_name'),
            'description'  => $this->request->getPost('description') ?: '', // Sesuai kolom database
            'generated_at' => date('Y-m-d H:i:s'), // Sesuai kolom database
            'content'      => json_encode([
                'statistics'      => $taskStats,
                'completed_tasks' => $completedTasks,
            ]),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->insert($data);
            return redirect()->to('/report')->with('success', 'Report berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->to('/report')->with('error', 'Gagal membuat report: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $model = new M_Report();
        // Keamanan: Pastikan user hanya bisa edit report miliknya sendiri
        $report = $model->where(['report_id' => $id, 'user_id' => session()->get('user_id')])->first();
        
        if (!$report) return redirect()->to('/report')->with('error', 'Report tidak ditemukan.');
        
        return view('Backend/Report/form', ['report' => $report]);
    }

    public function update($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $model = new M_Report();
        
        $data = [
            'title'       => $this->request->getPost('title'),
            'report_type' => $this->request->getPost('report_type'),
            'period'      => $this->request->getPost('period'),
            'file_name'   => $this->request->getPost('file_name'),
            'description' => $this->request->getPost('description') ?: '',
            'updated_at'  => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->where(['report_id' => $id, 'user_id' => session()->get('user_id')])->set($data)->update();
            return redirect()->to('/report')->with('success', 'Report berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->to('/report')->with('error', 'Gagal memperbarui report: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $model = new M_Report();
        try {
            // Keamanan tambahan
            $model->where(['report_id' => $id, 'user_id' => session()->get('user_id')])->delete();
            return redirect()->to('/report')->with('success', 'Report berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->to('/report')->with('error', 'Gagal menghapus report: ' . $e->getMessage());
        }
    }

    public function downloadPdf($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $model = new M_Report();
        $report = $model->where(['report_id' => $id, 'user_id' => session()->get('user_id')])->first();
        
        if (!$report) {
            return redirect()->to('/report')->with('error', 'Report tidak ditemukan!');
        }
        
        // PERBAIKAN: Ambil data dari JSON `content` yang sudah disimpan saat Generate
        // (Karena report adalah 'snapshot' / rekam jejak pada waktu dibuat)
        $content = json_decode($report['content'], true);
        $completedTasks = $content['completed_tasks'] ?? [];
        $taskStats = $content['statistics'] ?? [];
        
        $html = $this->generatePdfContent($report, $completedTasks, $taskStats);
        
        require_once(ROOTPATH . 'vendor/autoload.php');
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = $report['file_name'] ?: 'report_' . $report['report_id'] . '.pdf';
        if (!str_ends_with($filename, '.pdf')) {
            $filename .= '.pdf';
        }
        
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }

    private function generatePdfContent($report, $completedTasks, $taskStats)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . esc($report['title']) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
                .section { margin-bottom: 20px; }
                .section h3 { color: #333; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 14px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .stats { width: 100%; margin-bottom: 20px; text-align: center; }
                .stat-box { display: inline-block; width: 22%; border: 1px solid #ddd; padding: 15px 5px; margin: 0 1%; }
                .stat-number { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>' . esc($report['title']) . '</h2>
                <div style="margin-bottom: 5px;">Periode: ' . esc($report['period']) . '</div>
                <div style="font-size: 12px; color: #666;">Dibuat pada: ' . (isset($report['created_at']) ? date('d F Y, H:i', strtotime($report['created_at'])) : '-') . '</div>
            </div>';

        $html .= '<div class="stats">
            <div class="stat-box"><div class="stat-number" style="color:#007bff;">' . ($taskStats['total'] ?? 0) . '</div><div>Total Tugas</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#28a745;">' . ($taskStats['completed'] ?? 0) . '</div><div>Selesai</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#ffc107;">' . ($taskStats['pending'] ?? 0) . '</div><div>Pending</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#17a2b8;">' . ($taskStats['completion_rate'] ?? 0) . '%</div><div>Penyelesaian</div></div>
        </div>';

        $html .= '<div class="section">
            <h3>Daftar Tugas Selesai</h3>';
        $html .= '<table><thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Prioritas</th><th>Tanggal Selesai</th></tr></thead><tbody>';
        
        $no = 1;
        foreach ($completedTasks as $task) {
            $html .= '<tr>';
            $html .= '<td style="text-align: center;">' . $no++ . '</td>';
            $html .= '<td>' . esc($task['title']) . '</td>';
            $html .= '<td>' . esc($task['category']) . '</td>';
            $html .= '<td>' . esc(ucfirst($task['priority'])) . '</td>';
            $html .= '<td>' . (isset($task['completed_at']) ? date('d-m-Y H:i', strtotime($task['completed_at'])) : '-') . '</td>';
            $html .= '</tr>';
        }
        if ($no === 1) {
            $html .= '<tr><td colspan="5" style="text-align:center; padding: 20px;">Tidak ada tugas selesai dalam laporan ini.</td></tr>';
        }
        $html .= '</tbody></table>';
        $html .= '</div>';

        $html .= '</body></html>';
        return $html;
    }

    public function taskHistory()
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        
        $completedTasks = $taskModel->getCompletedTasks($user_id);
        $taskStats = $taskModel->getTaskStatsOptimized($user_id);
        
        return view('Backend/Report/task_history', [
            'completedTasks' => $completedTasks,
            'taskStats'      => $taskStats
        ]);
    }

    public function view($id)
    {
        if (!session()->get('user_id')) return redirect()->to('/auth/login');
        
        $reportModel = new M_Report();
        $report = $reportModel->where(['report_id' => $id, 'user_id' => session()->get('user_id')])->first();
        
        if (!$report) {
            return redirect()->to('/report')->with('error', 'Report tidak ditemukan');
        }
        
        return view('Backend/Report/detail', ['report' => $report]);
    }
}