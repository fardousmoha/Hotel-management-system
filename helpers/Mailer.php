<?php

declare(strict_types=1);

namespace Helpers;

class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $setting = new \Models\Setting();
        $fromEmail = $setting->get('smtp_from_email', 'noreply@hotel.com');
        $fromName = $setting->get('hotel_name', app_config('name'));

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $fromName . ' <' . $fromEmail . '>',
        ];

        return mail($to, $subject, $body, implode("\r\n", $headers));
    }

    public static function bookingConfirmation(array $booking, array $customer): bool
    {
        if (empty($customer['email'])) {
            return false;
        }

        $subject = 'Booking Confirmation - ' . $booking['booking_code'];
        $body = '<h2>Booking Confirmed</h2>
            <p>Dear ' . e($customer['first_name']) . ',</p>
            <p>Your booking has been confirmed.</p>
            <table>
                <tr><td>Booking Code:</td><td><strong>' . e($booking['booking_code']) . '</strong></td></tr>
                <tr><td>Check-In:</td><td>' . format_date($booking['check_in_date']) . '</td></tr>
                <tr><td>Check-Out:</td><td>' . format_date($booking['check_out_date']) . '</td></tr>
                <tr><td>Total Amount:</td><td>' . format_currency((float)$booking['total_amount']) . '</td></tr>
            </table>
            <p>Thank you for choosing us!</p>';

        return self::send($customer['email'], $subject, $body);
    }

    public static function paymentReminder(array $invoice, array $customer): bool
    {
        if (empty($customer['email'])) {
            return false;
        }

        $subject = 'Payment Reminder - Invoice ' . $invoice['invoice_number'];
        $body = '<h2>Payment Reminder</h2>
            <p>Dear ' . e($customer['first_name']) . ',</p>
            <p>This is a reminder for your pending payment.</p>
            <p>Invoice: <strong>' . e($invoice['invoice_number']) . '</strong></p>
            <p>Balance Due: <strong>' . format_currency((float)$invoice['balance']) . '</strong></p>';

        return self::send($customer['email'], $subject, $body);
    }
}
