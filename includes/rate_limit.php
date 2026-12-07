<?php
/**
 * includes/rate_limit.php
 *
 * Simple file-based rate limiter used for brute-force protection on
 * login forms and for throttling the forgot-password / verify-code /
 * reset-password flow. Deliberately does NOT use the database - the
 * project's schema (admins, users, rooms, bookings, password_resets)
 * is off-limits for new tables/columns, so attempt counters are kept
 * in a small JSON file under storage/ instead.
 *
 * storage/ is blocked from direct web access via storage/.htaccess.
 *
 * Usage:
 *   $limiter = rate_limit_check("login:" . $email . ":" . $ip, 5, 900);
 *   if (!$limiter['allowed']) {
 *       // show $limiter['retry_after'] seconds remaining
 *   }
 *   ...
 *   rate_limit_hit("login:" . $email . ":" . $ip);        // on failure
 *   rate_limit_reset("login:" . $email . ":" . $ip);      // on success
 */

define('RATE_LIMIT_FILE', __DIR__ . '/../storage/rate_limits.json');

/**
 * Read the current attempt log, pruning anything older than 24h so the
 * file never grows without bound.
 */
function rate_limit_read(): array
{
    if (!file_exists(RATE_LIMIT_FILE)) {
        return [];
    }

    $fh = fopen(RATE_LIMIT_FILE, 'r');
    if (!$fh) {
        return [];
    }

    flock($fh, LOCK_SH);
    $raw = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [];
    }

    $cutoff = time() - 86400;
    foreach ($data as $key => $entry) {
        if (!isset($entry['last']) || $entry['last'] < $cutoff) {
            unset($data[$key]);
        }
    }

    return $data;
}

function rate_limit_write(array $data): void
{
    $dir = dirname(RATE_LIMIT_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $fh = fopen(RATE_LIMIT_FILE, 'c+');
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
 * Check whether $key is currently allowed to attempt an action.
 *
 * @param string $key        Unique bucket name, e.g. "login:email@x.com:1.2.3.4"
 * @param int    $maxAttempts Attempts allowed within the window
 * @param int    $windowSeconds Lockout duration once the limit is hit
 * @return array{allowed:bool, retry_after:int, attempts:int}
 */
function rate_limit_check(string $key, int $maxAttempts, int $windowSeconds): array
{
    $data = rate_limit_read();
    $entry = $data[$key] ?? ['count' => 0, 'last' => 0, 'locked_until' => 0];

    $now = time();

    if (!empty($entry['locked_until']) && $entry['locked_until'] > $now) {
        return [
            'allowed'     => false,
            'retry_after' => $entry['locked_until'] - $now,
            'attempts'    => $entry['count'],
        ];
    }

    // Lock has expired (or never existed) - if the window itself has
    // elapsed since the last attempt, the counter effectively resets.
    if (!empty($entry['locked_until']) && $entry['locked_until'] <= $now) {
        $entry = ['count' => 0, 'last' => 0, 'locked_until' => 0];
        $data[$key] = $entry;
        rate_limit_write($data);
    }

    return [
        'allowed'     => $entry['count'] < $maxAttempts,
        'retry_after' => 0,
        'attempts'    => $entry['count'],
    ];
}

/**
 * Record a failed attempt for $key. Once $maxAttempts is reached, the
 * bucket is locked for $windowSeconds.
 */
function rate_limit_hit(string $key, int $maxAttempts, int $windowSeconds): void
{
    $data = rate_limit_read();
    $entry = $data[$key] ?? ['count' => 0, 'last' => 0, 'locked_until' => 0];

    $entry['count']++;
    $entry['last'] = time();

    if ($entry['count'] >= $maxAttempts) {
        $entry['locked_until'] = time() + $windowSeconds;
    }

    $data[$key] = $entry;
    rate_limit_write($data);
}

/**
 * Clear the counter for $key (call on a successful login / action).
 */
function rate_limit_reset(string $key): void
{
    $data = rate_limit_read();
    if (isset($data[$key])) {
        unset($data[$key]);
        rate_limit_write($data);
    }
}

/**
 * Best-effort client IP, used as part of the rate-limit bucket key.
 */
function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
