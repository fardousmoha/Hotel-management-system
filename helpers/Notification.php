<?php

declare(strict_types=1);

namespace Helpers;

class Notification
{
    public static function create(
        string $type,
        string $title,
        string $message,
        ?int $userId = null,
        ?int $customerId = null,
        string $channel = 'system'
    ): int {
        $db = \Config\Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO notifications (user_id, customer_id, type, title, message, channel, created_at)
             VALUES (:user_id, :customer_id, :type, :title, :message, :channel, NOW())'
        );
        $stmt->execute([
            'user_id'     => $userId,
            'customer_id' => $customerId,
            'type'        => $type,
            'title'       => $title,
            'message'     => $message,
            'channel'     => $channel,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function getUnread(int $userId): array
    {
        $db = \Config\Database::getConnection();
        $stmt = $db->prepare(
            'SELECT * FROM notifications WHERE user_id = :user_id AND is_read = 0 ORDER BY created_at DESC LIMIT 10'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function markRead(int $id): void
    {
        $db = \Config\Database::getConnection();
        $stmt = $db->prepare('UPDATE notifications SET is_read = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function bookingConfirmation(int $bookingId): void
    {
        $bookingModel = new \Models\Booking();
        $booking = $bookingModel->findWithDetails($bookingId);
        if (!$booking) {
            return;
        }

        self::create(
            'booking_confirmation',
            'Booking Confirmed',
            'Booking ' . $booking['booking_code'] . ' has been confirmed.',
            null,
            $booking['customer_id']
        );

        \Helpers\Mailer::bookingConfirmation($booking, $booking);
    }
}
