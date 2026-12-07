<?php
/**
 * admin/includes/notifications.php
 *
 * Notifications are derived live from real data - no notifications
 * table exists or is needed. Three categories:
 *   - New Booking     (bookings.created_at)
 *   - New User        (users.created_at)
 *   - New Contact Msg (contact_messages.created_at)
 *
 * "Read" state is a single "last viewed" timestamp per admin, stored
 * in storage/notifications_state.json (same file-based pattern as
 * includes/rate_limit.php). Opening the notifications panel updates
 * that timestamp to now, which is what makes the unread badge return
 * to zero automatically - nothing needs to be marked individually.
 */

if (!defined('ADMIN_PANEL')) {
    http_response_code(403);
    exit('Direct access not permitted.');
}

define('NOTIFICATIONS_STATE_FILE', __DIR__ . '/../../storage/notifications_state.json');

function notifications_read_state(): array
{
    if (!file_exists(NOTIFICATIONS_STATE_FILE)) {
        return [];
    }

    $fh = fopen(NOTIFICATIONS_STATE_FILE, 'r');
    if (!$fh) {
        return [];
    }

    flock($fh, LOCK_SH);
    $raw = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);

    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function notifications_write_state(array $data): void
{
    $dir = dirname(NOTIFICATIONS_STATE_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $fh = fopen(NOTIFICATIONS_STATE_FILE, 'c+');
    if (!$fh) {
        return;
    }

    flock($fh, LOCK_EX);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($data));
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
}

/**
 * Last time this admin viewed the notifications panel, as a
 * Y-m-d H:i:s string. Defaults to 30 days ago for a first-ever visit,
 * so a brand-new admin isn't instantly flooded with months of history.
 */
function notifications_last_viewed(int $adminId): string
{
    $state = notifications_read_state();
    return $state[(string)$adminId]['last_viewed'] ?? date('Y-m-d H:i:s', strtotime('-30 days'));
}

function notifications_mark_viewed(int $adminId): void
{
    $state = notifications_read_state();
    $state[(string)$adminId] = ['last_viewed' => date('Y-m-d H:i:s')];
    notifications_write_state($state);
}

/**
 * Build the live notification list + unread count for the given admin.
 *
 * @return array{items: array, unread_count: int}
 */
function get_admin_notifications(PDO $pdo, int $adminId, int $limit = 10): array
{
    $lastViewed = notifications_last_viewed($adminId);

    $items = [];

    $bookings = $pdo->prepare("
        SELECT bookings.id, bookings.full_name, bookings.created_at, rooms.title
        FROM bookings
        INNER JOIN rooms ON bookings.room_id = rooms.id
        ORDER BY bookings.created_at DESC
        LIMIT 15
    ");
    $bookings->execute();
    foreach ($bookings->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $items[] = [
            'type'      => 'booking',
            'icon'      => 'fa-calendar-check',
            'text'      => htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') . ' booked ' . htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'),
            'link'      => 'bookings.php',
            'time'      => $row['created_at'],
            'is_unread' => $row['created_at'] > $lastViewed,
        ];
    }

    $users = $pdo->prepare("
        SELECT id, full_name, created_at
        FROM users
        ORDER BY created_at DESC
        LIMIT 15
    ");
    $users->execute();
    foreach ($users->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $items[] = [
            'type'      => 'user',
            'icon'      => 'fa-user-plus',
            'text'      => htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') . ' created an account',
            'link'      => 'users.php',
            'time'      => $row['created_at'],
            'is_unread' => $row['created_at'] > $lastViewed,
        ];
    }

    $messages = $pdo->prepare("
        SELECT id, name, created_at
        FROM contact_messages
        ORDER BY created_at DESC
        LIMIT 15
    ");
    $messages->execute();
    foreach ($messages->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $items[] = [
            'type'      => 'message',
            'icon'      => 'fa-envelope',
            'text'      => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . ' sent a message',
            'link'      => 'messages.php',
            'time'      => $row['created_at'],
            'is_unread' => $row['created_at'] > $lastViewed,
        ];
    }

    usort($items, function ($a, $b) {
        return strcmp($b['time'], $a['time']);
    });

    $unreadCount = 0;
    foreach ($items as $item) {
        if ($item['is_unread']) {
            $unreadCount++;
        }
    }

    return [
        'items'         => array_slice($items, 0, $limit),
        'unread_count'  => $unreadCount,
    ];
}
