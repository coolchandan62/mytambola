<?php
// Tambola JSON API. No database required.
require_once __DIR__ . '/config.php';
tambola_start_session();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

$DATA_DIR = __DIR__ . '/data/games';

function ensure_data_dir() {
    global $DATA_DIR;
    foreach ([dirname($DATA_DIR), $DATA_DIR] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
            @chmod($dir, 0777);
        }
    }
    if (!is_dir($DATA_DIR)) {
        return 'Cannot create data/games folder';
    }
    if (!is_writable($DATA_DIR)) {
        @chmod($DATA_DIR, 0777);
    }
    if (!is_writable($DATA_DIR)) {
        return 'data/games is not writable. On the server run: chmod -R 777 data';
    }
    return null;
}

$dirError = ensure_data_dir();
if ($dirError) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $dirError]);
    exit;
}

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_body() {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true);
    return is_array($body) ? $body : [];
}

function safe_id($id) {
    return is_string($id) && preg_match('/^[a-zA-Z0-9_-]{1,60}$/', $id);
}

function game_path($id) {
    global $DATA_DIR;
    return $DATA_DIR . '/' . $id . '.json';
}

function read_game($id) {
    $p = game_path($id);
    if (!is_file($p)) return null;
    $raw = file_get_contents($p);
    $v = json_decode($raw, true);
    return is_array($v) ? $v : null;
}

function write_game($id, $state, &$error = null) {
    $dirError = ensure_data_dir();
    if ($dirError) {
        $error = $dirError;
        return false;
    }

    $path = game_path($id);
    $json = json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        $error = 'Could not encode game data';
        return false;
    }

    if (is_file($path) && !is_writable($path)) {
        @chmod($path, 0666);
    }

    $tmp = $path . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (@file_put_contents($tmp, $json) !== false) {
        if (is_file($path)) {
            @chmod($path, 0666);
            @unlink($path);
        }
        if (@rename($tmp, $path) || (@copy($tmp, $path) && @unlink($tmp))) {
            @chmod($path, 0666);
            return true;
        }
        @unlink($tmp);
    }

    if (@file_put_contents($path, $json, LOCK_EX) !== false) {
        @chmod($path, 0666);
        return true;
    }

    $dirOk = is_writable(dirname($path)) ? 'yes' : 'no';
    $fileOk = (!is_file($path) || is_writable($path)) ? 'yes' : 'no';
    $error = 'Could not write game JSON file (folder writable: ' . $dirOk . ', file writable: ' . $fileOk . '). On server run: chmod -R 777 data';
    return false;
}

function is_admin() {
    return !empty($_SESSION['tambola_admin']);
}

function require_admin() {
    if (!is_admin()) out(['ok' => false, 'error' => 'Admin login required'], 401);
}

function destroy_admin_session() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'] ?? APP_BASE_PATH, $p['domain'] ?? '', !empty($p['secure']), !empty($p['httponly']));
    }
    session_destroy();
}

$action = $_GET['action'] ?? '';

if ($action === 'session') {
    out(['ok' => true, 'loggedIn' => is_admin()]);
}

if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $password = (string)($body['password'] ?? $_POST['password'] ?? '');
    $expected = (string)ADMIN_PASSWORD;
    if ($password === '' || strlen($password) !== strlen($expected) || !hash_equals($expected, $password)) {
        out(['ok' => false, 'error' => 'Incorrect admin password'], 401);
    }
    session_regenerate_id(true);
    $_SESSION['tambola_admin'] = true;
    out(['ok' => true, 'loggedIn' => true]);
}

if ($action === 'logout') {
    destroy_admin_session();
    out(['ok' => true, 'loggedIn' => false]);
}

if (in_array($action, ['list', 'get', 'save', 'delete', 'scan_ticket'], true)) {
    require_admin();
}

if ($action === 'list') {
    $games = [];
    foreach (glob($DATA_DIR . '/*.json') ?: [] as $f) {
        $s = json_decode(@file_get_contents($f), true);
        if (!is_array($s)) continue;
        $games[] = [
            'gameId' => $s['gameId'] ?? basename($f, '.json'),
            'fileId' => basename($f, '.json'),
            'players' => count($s['players'] ?? []),
            'called' => count($s['called'] ?? []),
            'updatedAt' => filemtime($f),
        ];
    }
    usort($games, fn($a, $b) => $b['updatedAt'] <=> $a['updatedAt']);
    out(['ok' => true, 'games' => $games]);
}

if ($action === 'get') {
    $id = $_GET['game'] ?? '';
    if (!safe_id($id)) out(['ok' => false, 'error' => 'Invalid game ID. Use letters, numbers, hyphen or underscore only.'], 400);
    $s = read_game($id);
    out(['ok' => true, 'state' => $s, 'exists' => is_array($s)]);
}

function board_access_ok($gameId) {
    return !empty($_SESSION['tambola_board_access'][$gameId]);
}

function grant_board_access($gameId) {
    if (!isset($_SESSION['tambola_board_access']) || !is_array($_SESSION['tambola_board_access'])) {
        $_SESSION['tambola_board_access'] = [];
    }
    $_SESSION['tambola_board_access'][$gameId] = true;
}

// Check if a public board game exists (no game data leaked)
if ($action === 'board_meta') {
    $gameId = (string)($_GET['game'] ?? '');
    if (!safe_id($gameId)) out(['ok' => false, 'error' => 'Invalid game ID'], 400);
    $s = read_game($gameId);
    if (!$s) out(['ok' => false, 'error' => 'Game not found'], 404);
    out([
        'ok' => true,
        'unlocked' => board_access_ok($gameId),
        'gameLabel' => (string)($s['gameId'] ?? $gameId),
    ]);
}

// Unlock audience board with admin-shared passcode
if ($action === 'board_unlock' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $gameId = (string)($body['game'] ?? '');
    $pass = strtoupper(trim((string)($body['passcode'] ?? '')));
    if (!safe_id($gameId)) out(['ok' => false, 'error' => 'Invalid game ID'], 400);
    $s = read_game($gameId);
    if (!$s) out(['ok' => false, 'error' => 'Game not found'], 404);
    $expected = strtoupper(trim((string)($s['boardPasscode'] ?? '')));
    if ($expected === '' || $pass === '' || !hash_equals($expected, $pass)) {
        out(['ok' => false, 'error' => 'Incorrect passcode'], 403);
    }
    grant_board_access($gameId);
    out(['ok' => true, 'unlocked' => true, 'gameId' => $s['gameId'] ?? $gameId]);
}

// Public audience board feed — requires unlocked session for this game
if ($action === 'board') {
    $gameId = (string)($_GET['game'] ?? '');
    if (!safe_id($gameId)) out(['ok' => false, 'error' => 'Invalid game ID'], 400);
    $s = read_game($gameId);
    if (!$s) out(['ok' => false, 'error' => 'Game not found'], 404);
    if (!board_access_ok($gameId)) out(['ok' => false, 'error' => 'Passcode required', 'needPasscode' => true], 401);
    $called = array_values(array_filter(array_map('intval', $s['called'] ?? []), fn($n) => $n >= 1 && $n <= 90));
    out([
        'ok' => true,
        'gameId' => $s['gameId'] ?? $gameId,
        'boardVisible' => ($s['boardVisible'] ?? true) !== false,
        'called' => $called,
        'players' => count($s['players'] ?? []),
    ]);
}

// Call next number from unlocked board session
if ($action === 'board_draw' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $gameId = (string)($body['game'] ?? '');
    if (!safe_id($gameId)) out(['ok' => false, 'error' => 'Invalid game ID'], 400);
    $s = read_game($gameId);
    if (!$s) out(['ok' => false, 'error' => 'Game not found'], 404);
    if (!board_access_ok($gameId)) out(['ok' => false, 'error' => 'Passcode required', 'needPasscode' => true], 401);

    $called = [];
    $seen = [];
    foreach (($s['called'] ?? []) as $n) {
        $n = (int)$n;
        if ($n < 1 || $n > 90 || isset($seen[$n])) continue;
        $seen[$n] = true;
        $called[] = $n;
    }
    $pool = [];
    for ($i = 1; $i <= 90; $i++) {
        if (!isset($seen[$i])) $pool[] = $i;
    }
    if (!$pool) out(['ok' => false, 'error' => 'All 90 numbers called'], 400);

    $n = $pool[random_int(0, count($pool) - 1)];
    $called[] = $n;
    $s['called'] = $called;
    $writeError = null;
    $saveId = (string)($s['gameId'] ?? $gameId);
    if (!safe_id($saveId) || !write_game($saveId, $s, $writeError)) {
        out(['ok' => false, 'error' => $writeError ?: 'Could not save number'], 500);
    }
    out([
        'ok' => true,
        'number' => $n,
        'called' => $called,
        'gameId' => $saveId,
        'boardVisible' => ($s['boardVisible'] ?? true) !== false,
        'players' => count($s['players'] ?? []),
    ]);
}

function find_player_game($token) {
    global $DATA_DIR;
    if (!preg_match('/^[a-f0-9]{32,80}$/', $token)) return null;
    foreach (glob($DATA_DIR . '/*.json') ?: [] as $f) {
        $s = json_decode(@file_get_contents($f), true);
        if (!is_array($s)) continue;
        foreach (($s['players'] ?? []) as $i => $p) {
            $share = (string)($p['shareToken'] ?? '');
            if ($share !== '' && strlen($share) === strlen($token) && hash_equals($share, $token)) {
                return ['state' => $s, 'player' => $p, 'index' => $i, 'file' => $f];
            }
        }
    }
    return null;
}

if ($action === 'player') {
    $token = $_GET['token'] ?? '';
    $found = find_player_game($token);
    if (!$found) out(['ok' => false, 'error' => 'This ticket link is invalid or has been revoked'], 404);
    $s = $found['state'];
    $p = $found['player'];
    out([
        'ok' => true,
        'gameId' => $s['gameId'] ?? '',
        'player' => $p,
        'called' => $s['called'] ?? [],
        'marked' => array_values(array_map('intval', array_filter($p['marked'] ?? [], 'is_numeric'))),
        'marksResetAt' => (int)($s['marksResetAt'] ?? 0),
        'winners' => array_values(array_filter(
            $s['winners'] ?? [],
            fn($w) => ($w['playerId'] ?? '') === ($p['id'] ?? '')
        )),
        'categoriesEnabled' => $s['categoriesEnabled'] ?? [],
        'updatedAt' => @filemtime($found['file']) ?: time(),
    ]);
}

if ($action === 'mark' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $token = (string)($body['token'] ?? '');
    $marked = $body['marked'] ?? null;
    if (!is_array($marked)) out(['ok' => false, 'error' => 'Invalid marked numbers'], 400);
    $found = find_player_game($token);
    if (!$found) out(['ok' => false, 'error' => 'This ticket link is invalid or has been revoked'], 404);

    $ticketNums = [];
    foreach (($found['player']['grid'] ?? []) as $row) {
        foreach ((array)$row as $n) {
            if ($n === null || $n === '' || !is_numeric($n)) continue;
            $num = (int)$n;
            if ($num >= 1 && $num <= 90) $ticketNums[$num] = true;
        }
    }

    $clean = [];
    foreach ($marked as $n) {
        $n = (int)$n;
        if ($n >= 1 && $n <= 90 && isset($ticketNums[$n]) && !in_array($n, $clean, true)) {
            $clean[] = $n;
        }
    }
    if (count($clean) > 15) out(['ok' => false, 'error' => 'Too many marked numbers'], 400);

    $state = $found['state'];
    $state['players'][$found['index']]['marked'] = $clean;
    if (!safe_id($state['gameId'] ?? null)) out(['ok' => false, 'error' => 'Invalid game data'], 400);
    $writeError = null;
    if (!write_game($state['gameId'], $state, $writeError)) out(['ok' => false, 'error' => $writeError ?: 'Could not save marked numbers'], 500);
    out(['ok' => true, 'marked' => $clean]);
}

if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $s = $body['state'] ?? null;
    if (!is_array($s) || !safe_id($s['gameId'] ?? null)) {
        out(['ok' => false, 'error' => 'Invalid game data. Game ID can only contain letters, numbers, hyphen or underscore.'], 400);
    }
    if (count($s['called'] ?? []) > 90 || count($s['players'] ?? []) > 1000) {
        out(['ok' => false, 'error' => 'Game limits exceeded'], 400);
    }
    foreach (($s['players'] ?? []) as $p) {
        if (!is_array($p) || !preg_match('/^[a-f0-9]{32,80}$/', (string)($p['shareToken'] ?? ''))) {
            out(['ok' => false, 'error' => 'A player is missing a valid share token'], 400);
        }
    }

    // Keep live player marks + board-drawn numbers from disk unless admin reset.
    $existing = read_game($s['gameId']);
    if (is_array($existing)) {
        $incomingReset = (int)($s['marksResetAt'] ?? 0);
        $existingReset = (int)($existing['marksResetAt'] ?? 0);
        if ($incomingReset <= $existingReset) {
            $marksById = [];
            foreach (($existing['players'] ?? []) as $ep) {
                $pid = (string)($ep['id'] ?? '');
                if ($pid !== '') $marksById[$pid] = array_values(array_map('intval', array_filter($ep['marked'] ?? [], 'is_numeric')));
            }
            foreach ($s['players'] as $i => $p) {
                $pid = (string)($p['id'] ?? '');
                if ($pid !== '' && array_key_exists($pid, $marksById)) {
                    $s['players'][$i]['marked'] = $marksById[$pid];
                }
            }
            $s['marksResetAt'] = $existingReset;

            // If board page drew more numbers, don't let a stale admin save wipe them.
            $normCalled = static function ($arr) {
                $out = [];
                $seen = [];
                foreach ((array)$arr as $n) {
                    $n = (int)$n;
                    if ($n < 1 || $n > 90 || isset($seen[$n])) continue;
                    $seen[$n] = true;
                    $out[] = $n;
                }
                return $out;
            };
            $exCalled = $normCalled($existing['called'] ?? []);
            $inCalled = $normCalled($s['called'] ?? []);
            if (count($exCalled) > count($inCalled)) {
                $isPrefix = true;
                foreach ($inCalled as $i => $n) {
                    if ($exCalled[$i] !== $n) { $isPrefix = false; break; }
                }
                if ($isPrefix) $s['called'] = $exCalled;
            }
        }
    }

    $writeError = null;
    if (!write_game($s['gameId'], $s, $writeError)) out(['ok' => false, 'error' => $writeError ?: 'Could not write game JSON file'], 500);
    out(['ok' => true, 'saved' => true]);
}

function gemini_http_post($url, $payload) {
    $json = json_encode($payload);
    if ($json === false) return [null, 'encode_failed', 0];

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 35,
        ]);
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($raw === false) return [null, $err ?: 'network_error', $code];
        return [json_decode($raw, true), null, $code, $raw];
    }

    $ctx = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => $json,
            'timeout' => 90,
            'ignore_errors' => true,
        ],
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return [null, 'network_error', 0];
    $code = 0;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $code = (int)$m[1];
    }
    return [json_decode($raw, true), null, $code, $raw];
}

function normalize_ticket_grid($grid) {
    if (!is_array($grid) || count($grid) !== 3) return null;
    $out = [];
    $seen = [];
    for ($r = 0; $r < 3; $r++) {
        if (!is_array($grid[$r]) || count($grid[$r]) !== 9) return null;
        $row = [];
        for ($c = 0; $c < 9; $c++) {
            $v = $grid[$r][$c];
            if ($v === null || $v === '' || $v === '-' || $v === 0 || $v === '0') {
                $row[] = null;
                continue;
            }
            if (!is_numeric($v)) return null;
            $n = (int)$v;
            if ($n < 1 || $n > 90) return null;
            $min = $c === 0 ? 1 : ($c === 8 ? 80 : $c * 10);
            $max = $c === 0 ? 9 : ($c === 8 ? 90 : $c * 10 + 9);
            if ($n < $min || $n > $max) return null;
            if (isset($seen[$n])) return null;
            $seen[$n] = true;
            $row[] = $n;
        }
        $out[] = $row;
    }
    if (count($seen) !== 15) return null;
    for ($r = 0; $r < 3; $r++) {
        if (count(array_filter($out[$r], 'is_int')) !== 5) return null;
    }
    return $out;
}

if ($action === 'scan_ticket' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $scanFail = static function () {
        out(['ok' => false, 'error' => 'An error has occurred. Please try again.'], 502);
    };
    if (GEMINI_API_KEY === '') {
        $scanFail();
    }
    $body = request_body();
    $imageBase64 = (string)($body['image'] ?? '');
    $mime = strtolower((string)($body['mime'] ?? 'image/jpeg'));
    if (str_starts_with($imageBase64, 'data:')) {
        if (preg_match('#^data:([^;]+);base64,(.+)$#', $imageBase64, $m)) {
            $mime = strtolower($m[1]);
            $imageBase64 = $m[2];
        }
    }
    $imageBase64 = preg_replace('/\s+/', '', $imageBase64);
    if ($imageBase64 === '' || strlen($imageBase64) < 100) {
        out(['ok' => false, 'error' => 'Ticket image missing'], 400);
    }
    if (!in_array($mime, ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'], true)) {
        $mime = 'image/jpeg';
    }
    // ~4MB base64 limit
    if (strlen($imageBase64) > 5_500_000) {
        out(['ok' => false, 'error' => 'Image too large. Use a smaller photo.'], 400);
    }

    // Prefer lite/fast models first — ticket OCR does not need a heavy model.
    $primary = preg_replace('/[^a-zA-Z0-9._-]/', '', GEMINI_MODEL) ?: 'gemini-3.5-flash-lite';
    $models = array_values(array_unique(array_filter([
        $primary,
        'gemini-3.5-flash-lite',
        'gemini-flash-lite-latest',
    ])));

    $prompt = <<<'PROMPT'
Read this Tambola/Housie ticket. Reply ONLY JSON:
{"grid":[[9 cells],[9 cells],[9 cells]]}
Rules: 3x9 grid, exactly 15 numbers (5 per row), empty=null.
Cols: 1-9,10-19,20-29,30-39,40-49,50-59,60-69,70-79,80-90. Keep number positions as in the photo.
PROMPT;

    $payload = [
        'contents' => [[
            'parts' => [
                ['text' => $prompt],
                ['inline_data' => ['mime_type' => $mime, 'data' => $imageBase64]],
            ],
        ]],
        'generationConfig' => [
            'temperature' => 0,
            'maxOutputTokens' => 1024,
            'responseMimeType' => 'application/json',
        ],
    ];

    $isBusy = static function ($code, $data, $err) {
        $msg = strtolower((string)(($data['error']['message'] ?? '') . ' ' . ($err ?? '')));
        return $code === 429
            || $code === 503
            || str_contains($msg, 'high demand')
            || str_contains($msg, 'overloaded')
            || str_contains($msg, 'resource_exhausted')
            || str_contains($msg, 'unavailable')
            || str_contains($msg, 'try again');
    };

    $softRemap = static function ($grid) {
        if (!is_array($grid)) return null;
        $soft = [
            [null, null, null, null, null, null, null, null, null],
            [null, null, null, null, null, null, null, null, null],
            [null, null, null, null, null, null, null, null, null],
        ];
        $seen = [];
        for ($r = 0; $r < 3; $r++) {
            if (!isset($grid[$r]) || !is_array($grid[$r])) continue;
            foreach ($grid[$r] as $v) {
                if ($v === null || $v === '' || !is_numeric($v)) continue;
                $n = (int)$v;
                if ($n < 1 || $n > 90 || isset($seen[$n])) continue;
                $c = $n <= 9 ? 0 : ($n >= 80 ? 8 : intdiv($n, 10));
                $row = $r;
                if ($soft[$row][$c] !== null) {
                    foreach ([0, 1, 2] as $rr) {
                        if ($soft[$rr][$c] === null) { $row = $rr; break; }
                    }
                }
                if ($soft[$row][$c] !== null) continue;
                $soft[$row][$c] = $n;
                $seen[$n] = true;
            }
        }
        for ($c = 0; $c < 9; $c++) {
            $vals = [];
            for ($r = 0; $r < 3; $r++) if (is_int($soft[$r][$c])) $vals[] = $soft[$r][$c];
            sort($vals);
            $k = 0;
            for ($r = 0; $r < 3; $r++) {
                if (is_int($soft[$r][$c])) $soft[$r][$c] = $vals[$k++];
            }
        }
        return normalize_ticket_grid($soft);
    };

    $lastError = 'request_failed';
    $data = null;

    foreach ($models as $model) {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode($model) . ':generateContent?key=' . rawurlencode(GEMINI_API_KEY);
        for ($attempt = 1; $attempt <= 2; $attempt++) {
            $gemini = gemini_http_post($url, $payload);
            $data = $gemini[0] ?? null;
            $err = $gemini[1] ?? null;
            $code = (int)($gemini[2] ?? 0);

            if ($err) {
                $lastError = $err;
                if ($isBusy($code, is_array($data) ? $data : [], $err) && $attempt < 2) {
                    usleep(250000);
                    continue;
                }
                break;
            }
            if (!is_array($data)) {
                $lastError = 'invalid_response';
                break;
            }
            if (($code >= 400) || isset($data['error'])) {
                $lastError = (string)($data['error']['message'] ?? ('http_' . $code));
                if ($isBusy($code, $data, $lastError) && $attempt < 2) {
                    usleep(250000);
                    continue;
                }
                if ($isBusy($code, $data, $lastError) || $code === 404) {
                    break;
                }
                $scanFail();
            }

            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
            if (!is_string($text) || trim($text) === '') {
                $lastError = 'empty_result';
                break;
            }
            $parsed = json_decode($text, true);
            if (!is_array($parsed) && preg_match('/\{.*\}/s', $text, $m)) {
                $parsed = json_decode($m[0], true);
            }
            if (!is_array($parsed)) {
                $lastError = 'parse_failed';
                break;
            }

            $grid = $parsed['grid'] ?? $parsed;
            $normalized = normalize_ticket_grid($grid) ?: $softRemap($grid);
            if (!$normalized) {
                $lastError = 'invalid_layout';
                break;
            }
            out(['ok' => true, 'grid' => $normalized]);
        }
    }

    // Keep technical detail server-side only; never expose provider/model to the client.
    error_log('scan_ticket failed: ' . $lastError);
    $scanFail();
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = request_body();
    $ids = array_values(array_unique(array_filter([
        (string)($body['gameId'] ?? ''),
        (string)($body['fileId'] ?? ''),
    ], fn($id) => safe_id($id))));
    if (!$ids) out(['ok' => false, 'error' => 'Invalid game ID'], 400);
    foreach ($ids as $id) {
        $p = game_path($id);
        clearstatcache(true, $p);
        if (!is_file($p)) continue;
        @chmod($p, 0666);
        if (!@unlink($p)) {
            usleep(80000);
            clearstatcache(true, $p);
            if (is_file($p) && !@unlink($p)) out(['ok' => false, 'error' => 'Could not delete game'], 500);
        }
    }
    out(['ok' => true, 'deleted' => true]);
}

out(['ok' => false, 'error' => 'Unknown API action'], 400);
