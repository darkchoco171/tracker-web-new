<?php

namespace App\Libraries;

class EmailService
{
    protected $email;

    public function __construct()
    {
        $this->email = \Config\Services::email();
    }

    /**
     * Kirim email reminder
     * @param string $to      Alamat email tujuan
     * @param string $subject Subjek email
     * @param string $message Isi email (bisa HTML)
     * @return bool
     */
    public function sendReminder($to, $subject, $message)
    {
        $this->email->setTo($to);
        $this->email->setSubject($subject);
        $this->email->setMessage($message);

        return $this->email->send();
    }
}
