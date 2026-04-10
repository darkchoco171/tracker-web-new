<?php
namespace App\Controllers;

use App\Models\M_Report;
use App\Models\M_Task;
use App\Models\M_Pomodoro;
use Dompdf\Dompdf;

class Report extends BaseController
{
    public function index()
    {
        if (!session()->get('user_id')) {
            // Data dummy untuk guest
            $reports = [
                [
                    'title' => 'Laporan Riwayat Tugas',
                    'period' => 'Juni 2024',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
                ],
                [
                    'title' => 'Laporan Statistik',
                    'period' => 'Juni 2024',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 days'))
                ]
            ];
            return view('Backend/Report/list', ['reports' => $reports, 'pager' => null]);
        }
        
        $model = new M_Report();
        $user_id = session()->get('user_id');
        $reports = $model->getByUser($user_id);
        return view('Backend/Report/list', ['reports' => $reports]);
    }

    public function create()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        $completedTasks = $taskModel->getCompletedTasks($user_id, 10);
        $taskStats = $taskModel->getTaskStats($user_id);
        
        return view('Backend/Report/form', [
            'completedTasks' => $completedTasks,
            'taskStats' => $taskStats
        ]);
    }

    public function store()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Report();
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        
        // Get task statistics for report content
        $taskStats = $taskModel->getTaskStats($user_id);
        $completedTasks = $taskModel->getCompletedTasks($user_id, 20);
        
        $data = [
            'report_id' => $model->generateReportId(),
            'title' => $this->request->getPost('title'),
            'report_type' => $this->request->getPost('report_type'),
            'period' => $this->request->getPost('period'),
            'file_name' => $this->request->getPost('file_name'),
            'content' => json_encode([
                'statistics' => $taskStats,
                'completed_tasks' => $completedTasks,
                'generated_at' => date('Y-m-d H:i:s')
            ]),
            'user_id' => $user_id,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->insert($data);
            session()->setFlashdata('success', 'Report berhasil dibuat!');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal membuat report: ' . $e->getMessage());
        }
        
        return redirect()->to('/report');
    }

    public function edit($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        $model = new M_Report();
        $report = $model->where('report_id', $id)->first();
        return view('Backend/Report/form', ['report' => $report]);
    }

    public function update($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        $model = new M_Report();
        $data = [
            'title' => $this->request->getPost('title'),
            'report_type' => $this->request->getPost('report_type'),
            'period' => $this->request->getPost('period'),
            'file_name' => $this->request->getPost('file_name'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        try {
            $model->where('report_id', $id)->set($data)->update();
            session()->setFlashdata('success', 'Report berhasil diperbarui!');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal memperbarui report: ' . $e->getMessage());
        }
        
        return redirect()->to('/report');
    }

    public function delete($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        $model = new M_Report();
        try {
            $model->where('report_id', $id)->delete();
            session()->setFlashdata('success', 'Report berhasil dihapus!');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menghapus report: ' . $e->getMessage());
        }
        return redirect()->to('/report');
    }

    // Download report as PDF
    public function downloadPdf($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $model = new M_Report();
        $report = $model->where('report_id', $id)->first();
        
        if (!$report) {
            session()->setFlashdata('error', 'Report tidak ditemukan!');
            return redirect()->to('/report');
        }
        
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        $completedTasks = $taskModel->getCompletedTasks($user_id);
        $taskStats = $taskModel->getTaskStats($user_id);
        
        // Generate PDF content
        $html = $this->generatePdfContent($report, $completedTasks, $taskStats);
        
        // Pastikan autoload composer sudah di-include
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

    // Generate PDF content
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
                table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .stats { display: flex; gap: 16px; margin-bottom: 20px; }
                .stat-box { border: 1px solid #ddd; padding: 10px; text-align: center; width: 25%; }
                .stat-number { font-size: 24px; font-weight: bold; color: #007bff; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>' . esc($report['title']) . '</h2>
                <div>Periode: ' . esc($report['period']) . '</div>
                <div>Dibuat: ' . (isset($report['created_at']) ? date('d/m/Y H:i', strtotime($report['created_at'])) : '-') . '</div>
            </div>';

        // Statistik box
        $html .= '<div class="stats">
            <div class="stat-box"><div class="stat-number">' . ($taskStats['total'] ?? 0) . '</div><div>Total Tugas</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#28a745;">' . ($taskStats['completed'] ?? 0) . '</div><div>Selesai</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#ffc107;">' . ($taskStats['pending'] ?? 0) . '</div><div>Pending</div></div>
            <div class="stat-box"><div class="stat-number" style="color:#17a2b8;">' . ($taskStats['completion_rate'] ?? 0) . '%</div><div>Completion Rate</div></div>
        </div>';

        // Daftar tugas selesai
        $html .= '<div class="section">
            <h3>Daftar Tugas Selesai</h3>';
        $html .= '<table><thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Prioritas</th><th>Deadline</th></tr></thead><tbody>';
        $no = 1;
        foreach ($completedTasks as $task) {
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . esc($task['title']) . '</td>';
            $html .= '<td>' . esc($task['category']) . '</td>';
            $html .= '<td>' . esc(ucfirst($task['priority'])) . '</td>';
            $html .= '<td>' . (isset($task['deadline']) ? date('d-m-Y H:i', strtotime($task['deadline'])) : '-') . '</td>';
            $html .= '</tr>';
        }
        if ($no === 1) {
            $html .= '<tr><td colspan="5" style="text-align:center;">Tidak ada tugas selesai.</td></tr>';
        }
        $html .= '</tbody></table>';
        $html .= '</div>';

        $html .= '</body></html>';
        return $html;
    }

    // New method to show task history
    public function taskHistory()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth/login');
        }
        
        $taskModel = new M_Task();
        $user_id = session()->get('user_id');
        $completedTasks = $taskModel->getCompletedTasks($user_id);
        $taskStats = $taskModel->getTaskStats($user_id);
        
        return view('Backend/Report/task_history', [
            'completedTasks' => $completedTasks,
            'taskStats' => $taskStats
        ]);
    }

    public function view($id)
    {
        $reportModel = new \App\Models\M_Report();
        $report = $reportModel->where('report_id', $id)->first();
        if (!$report) {
            return redirect()->to('/report')->with('error', 'Report tidak ditemukan');
        }
        return view('Backend/Report/detail', ['report' => $report]);
    }
} 