<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

/**
 * EmailService — wrapper for CI4 Email to send HTML mails.
 */
class EmailService
{
    protected Email $mailer;
    protected string $baseUrl;

    public function __construct()
    {
        $this->mailer  = \Config\Services::email();
        $this->baseUrl = rtrim(base_url(), '/') . '/';
    }

    // ----------------------------------------------------------------
    // Welcome Email
    // ----------------------------------------------------------------
    public function sendWelcome(string $toEmail, string $toName): bool
    {
        $body = view('emails/welcome', [
            'name'     => $toName,
            'email'    => $toEmail,
            'base_url' => $this->baseUrl,
        ]);

        return $this->send(
            to:      $toEmail,
            name:    $toName,
            subject: '🌴 Welcome to Kerala Tours — God\'s Own Country!',
            body:    $body
        );
    }

    // ----------------------------------------------------------------
    // Forgot Password Email
    // ----------------------------------------------------------------
    public function sendPasswordReset(string $toEmail, string $toName, string $token): bool
    {
        $resetUrl  = $this->baseUrl . 'reset-password/' . $token;
        $expiresAt = date('d M Y, h:i A', strtotime('+30 minutes'));

        $body = view('emails/forgot_password', [
            'name'       => $toName,
            'email'      => $toEmail,
            'reset_url'  => $resetUrl,
            'expires_at' => $expiresAt,
        ]);

        return $this->send(
            to:      $toEmail,
            name:    $toName,
            subject: '🔐 Reset Your Kerala Tours Password',
            body:    $body
        );
    }

    // ----------------------------------------------------------------
    // Booking Confirmation Email
    // ----------------------------------------------------------------
    public function sendBookingConfirmation(string $toEmail, array $data): bool
    {
        $body = view('emails/booking_confirmation', array_merge($data, [
            'base_url' => $this->baseUrl,
        ]));

        return $this->send(
            to:      $toEmail,
            name:    $data['user_name'],
            subject: '✅ Booking Confirmed — Kerala Tours #KT-' . str_pad($data['booking_id'], 5, '0', STR_PAD_LEFT),
            body:    $body
        );
    }

    // ----------------------------------------------------------------
    // Booking Status Update Email (confirmed / cancelled)
    // ----------------------------------------------------------------
    public function sendBookingStatusUpdate(string $toEmail, array $data): bool
    {
        $status    = $data['status'];
        $isConfirmed = $status === 'confirmed';
        $subjectIcon = $isConfirmed ? '✅' : '❌';
        $subjectText = $isConfirmed ? 'Booking Confirmed' : 'Booking Cancelled';

        $body = view('emails/booking_status_update', array_merge($data, [
            'base_url' => $this->baseUrl,
        ]));

        return $this->send(
            to:      $toEmail,
            name:    $data['user_name'],
            subject: $subjectIcon . ' ' . $subjectText . ' — Kerala Tours #KT-' . str_pad($data['booking_id'], 5, '0', STR_PAD_LEFT),
            body:    $body
        );
    }

    // ----------------------------------------------------------------
    // Core send method
    // ----------------------------------------------------------------
    private function send(string $to, string $name, string $subject, string $body): bool
    {
        try {
            $this->mailer->clear();
            $this->mailer->setTo($to, $name);
            $this->mailer->setSubject($subject);
            $this->mailer->setMessage($body);

            $result = $this->mailer->send(false);

            if (!$result) {
                log_message('error', '[EmailService] Failed to send email to ' . $to . ' | ' . $this->mailer->printDebugger(['headers']));
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[EmailService] Exception: ' . $e->getMessage());
            return false;
        }
    }
}
