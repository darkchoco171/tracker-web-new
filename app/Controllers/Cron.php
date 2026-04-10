<?php
namespace App\Controllers;

use App\Models\M_Reminder;
use App\Models\M_Member;
use App\Libraries\EmailService;

class Cron extends \CodeIgniter\Controller
{
    /**
     * Jalankan cron job pengiriman email reminder otomatis
     * (Panggil via CLI atau scheduler)
     */
    public function sendReminders()
    {
        $reminderModel = new M_Reminder();
        $memberModel = new M_Member();
        $emailService = new EmailService();

        $reminders = $reminderModel->getDueReminders();
        foreach ($reminders as $reminder) {
            $user = $memberModel->find($reminder['user_id']);
            if ($user && !empty($user['email'])) {
                $subject = 'Reminder dari Fokusin';
                $message = $reminder['message'] . "<br>Waktu: " . $reminder['remind_at'];
                $emailService->sendReminder($user['email'], $subject, $message);
            }
            // Update status is_sent
            $reminderModel->update($reminder['reminder_id'], ['is_sent' => 1]);
        }
        echo "Reminders sent: " . count($reminders);
    }
    // public function test()
    // {
    //     echo "CLI Test OK";
    // }
} 