<?php
/**
 * Backend API Router for cPanel (PHP 7.4 / 8.x) - High Performance
 * Sistem Presensi Wajah SMAN 9 JENEPONTO
 */

@ini_set('display_errors', '0');
@error_reporting(0);

if (
    extension_loaded('zlib') &&
    !ini_get('zlib.output_compression') &&
    isset($_SERVER['HTTP_ACCEPT_ENCODING']) &&
    strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false
) {
    @ob_start('ob_gzhandler');
}

header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Jakarta');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$dbPath = __DIR__ . '/data/db.json';

if (!file_exists($dbPath)) {
    if (!is_dir(__DIR__ . '/data')) {
        @mkdir(__DIR__ . '/data', 0755, true);
    }
    $initialDb = [
        "config" => ["supabaseUrl" => "", "supabaseAnonKey" => ""],
        "lokasi_sekolah" => [
            "nama" => "SMAN 9 JENEPONTO",
            "alamat" => "",
            "place_id" => "",
            "lat" => null,
            "lng" => null,
            "radius_meter" => 150,
            "mode_validasi_lokasi" => "catat",
            "blokir_fake_gps" => false,
            "wajib_wifi_sekolah" => false,
            "allowed_ips" => [],
            "updated_at" => null
        ],
        "dosen" => [
            [
                "id" => "guru-sman",
                "nip" => "198501012015041001",
                "nama" => "Budi Santoso, S.Pd.",
                "email" => "guru@sman.sch.id",
                "password" => "12345678",
                "departemen" => "SMAN 9 JENEPONTO",
                "foto_url" => "",
                "assigned_matkul" => ["FIS12", "MAT12", "INF12"]
            ]
        ],
        "jadwal" => [
            [
                "id" => "sched-fis-12",
                "dosen_id" => "guru-sman",
                "kode_matkul" => "FIS12",
                "nama_matkul" => "Fisika",
                "kelas" => "XII IPA 1",
                "hari" => "Kamis",
                "jam_mulai" => "07:30",
                "jam_selesai" => "09:00",
                "ruang" => "R. XII-1",
                "sks" => 2
            ],
            [
                "id" => "sched-mat-12",
                "dosen_id" => "guru-sman",
                "kode_matkul" => "MAT12",
                "nama_matkul" => "Matematika Wajib",
                "kelas" => "XII IPA 1",
                "hari" => "Senin",
                "jam_mulai" => "07:30",
                "jam_selesai" => "09:45",
                "ruang" => "R. XII-1",
                "sks" => 3
            ],
            [
                "id" => "sched-inf-12",
                "dosen_id" => "guru-sman",
                "kode_matkul" => "INF12",
                "nama_matkul" => "Informatika",
                "kelas" => "XII IPA 2",
                "hari" => "Rabu",
                "jam_mulai" => "10:00",
                "jam_selesai" => "11:30",
                "ruang" => "Lab Komputer",
                "sks" => 2
            ]
        ],
        "sesi_aktif" => [
            [
                "kode_matkul" => "FIS12",
                "nama_matkul" => "Fisika (XII IPA 1)",
                "kelas" => "XII IPA 1",
                "dosen_id" => "guru-sman",
                "dosen_nama" => "Budi Santoso, S.Pd.",
                "status" => "aktif",
                "mode" => "luring",
                "tanggal" => date('Y-m-d'),
                "hari" => "Kamis",
                "jam_mulai" => "07:30",
                "jam_selesai" => "09:00",
                "toleransi_menit" => 15,
                "ruang" => "R. XII-1",
                "started_at" => date('c')
            ]
        ],
        "mahasiswa" => [
            [
                "id" => "siswa-alvyn",
                "nim" => "2026001",
                "nis" => "2026001",
                "nisn" => "0081234501",
                "nama" => "Alvyn Cahya Kusuma",
                "email" => "alvyn.cahya@sman.sch.id",
                "password" => "12345678",
                "prodi" => "XII IPA 1",
                "jurusan" => "XII IPA 1",
                "angkatan" => "2026",
                "foto_url" => "",
                "descriptor" => null,
                "faceDescriptor" => null,
                "created_at" => date('c')
            ],
            [
                "id" => "siswa-nayaka",
                "nim" => "2026002",
                "nis" => "2026002",
                "nisn" => "0081234502",
                "nama" => "Nayaka Arkana Mahya Wisesa",
                "email" => "nayaka.arkana@sman.sch.id",
                "password" => "12345678",
                "prodi" => "XII IPA 1",
                "jurusan" => "XII IPA 1",
                "angkatan" => "2026",
                "foto_url" => "",
                "descriptor" => null,
                "faceDescriptor" => null,
                "created_at" => date('c')
            ],
            [
                "id" => "siswa-athar",
                "nim" => "2026003",
                "nis" => "2026003",
                "nisn" => "0081234503",
                "nama" => "Muhammad Athar Agitama",
                "email" => "muhammad.athar@sman.sch.id",
                "password" => "12345678",
                "prodi" => "XII IPA 1",
                "jurusan" => "XII IPA 1",
                "angkatan" => "2026",
                "foto_url" => "",
                "descriptor" => null,
                "faceDescriptor" => null,
                "created_at" => date('c')
            ],
            [
                "id" => "siswa-andika",
                "nim" => "2026004",
                "nis" => "2026004",
                "nisn" => "0081234504",
                "nama" => "Andika Galuh Pramudya",
                "email" => "andika.galuh@sman.sch.id",
                "password" => "12345678",
                "prodi" => "XII IPA 2",
                "jurusan" => "XII IPA 2",
                "angkatan" => "2026",
                "foto_url" => "",
                "descriptor" => null,
                "faceDescriptor" => null,
                "created_at" => date('c')
            ],
            [
                "id" => "siswa-aedrian",
                "nim" => "2026005",
                "nis" => "2026005",
                "nisn" => "0081234505",
                "nama" => "Aedrian Khaidarkarrar Hadhyan",
                "email" => "aedrian.khaidarkarrar@sman.sch.id",
                "password" => "12345678",
                "prodi" => "XII IPS 1",
                "jurusan" => "XII IPS 1",
                "angkatan" => "2026",
                "foto_url" => "",
                "descriptor" => null,
                "faceDescriptor" => null,
                "created_at" => date('c')
            ]
        ],
        "kehadiran" => [],
        "pengajuan_izin" => []
    ];
    @file_put_contents($dbPath, json_encode($initialDb, JSON_UNESCAPED_UNICODE));
}

function getDB() {
    global $dbPath;
    $defaults = [
        "config" => ["supabaseUrl" => "", "supabaseAnonKey" => ""],
        "lokasi_sekolah" => [
            "nama" => "SMAN 9 JENEPONTO",
            "alamat" => "",
            "place_id" => "",
            "lat" => null,
            "lng" => null,
            "radius_meter" => 150,
            "mode_validasi_lokasi" => "catat",
            "blokir_fake_gps" => false,
            "wajib_wifi_sekolah" => false,
            "allowed_ips" => [],
            "updated_at" => null
        ],
        "dosen" => [],
        "jadwal" => [],
        "sesi_aktif" => [],
        "mahasiswa" => [],
        "kehadiran" => [],
        "pengajuan_izin" => []
    ];
    if (!file_exists($dbPath)) return $defaults;
    $raw = @file_get_contents($dbPath);
    $data = json_decode($raw, true);
    if (!is_array($data)) return $defaults;
    foreach ($defaults as $k => $v) {
        if (!isset($data[$k]) || !is_array($data[$k])) {
            $data[$k] = $v;
        }
    }
    return $data;
}

function saveDB($data) {
    global $dbPath;
    $dir = dirname($dbPath);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    if (file_exists($dbPath) && !is_writable($dbPath)) {
        @chmod($dbPath, 0664);
    }
    $encoded = json_encode($data, JSON_UNESCAPED_UNICODE);
    if ($encoded === false) return false;
    $written = @file_put_contents($dbPath, $encoded, LOCK_EX);
    if ($written === false) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "error" => "Server cPanel gagal menulis data/db.json. Pastikan permission folder 'data' (0755) dan file 'data/db.json' (0644/0664) dapat ditulis."
        ]);
        exit;
    }
    return true;
}

function findStudentMatch($students, $identifier) {
    $q = strtolower(trim($identifier));
    if ($q === '') return null;
    foreach ($students as $m) {
        $nis = strtolower(trim($m['nis'] ?? $m['nim'] ?? ''));
        $nisn = strtolower(trim($m['nisn'] ?? ''));
        $nama = strtolower(trim($m['nama'] ?? ''));
        $email = strtolower(trim($m['email'] ?? ''));
        $uname = explode('@', $email)[0];
        if ($q === $nis || ($nisn !== '' && $q === $nisn) || $q === $nama || $q === $email || $q === $uname) {
            return $m;
        }
    }
    foreach ($students as $m) {
        $nama = strtolower(trim($m['nama'] ?? ''));
        $tokens = preg_split('/\s+/', $nama);
        if (in_array($q, $tokens, true) || (strlen($q) >= 4 && strpos($nama, $q) !== false)) {
            return $m;
        }
    }
    return null;
}

function calcHaversineMeters($lat1, $lng1, $lat2, $lng2) {
    $R = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLng / 2) * sin($dLng / 2);
    return (int)round($R * 2 * atan2(sqrt($a), sqrt(1 - $a)));
}

function persistAuditPhoto($rawPhoto, $attId) {
    $val = trim((string)$rawPhoto);
    if ($val === '') return '';
    if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', $val, $m)) {
        return $val;
    }
    $decoded = base64_decode($m[2], true);
    if ($decoded === false || strlen($decoded) === 0) {
        return $val;
    }
    $auditDir = __DIR__ . '/data/audit';
    if (!is_dir($auditDir)) {
        @mkdir($auditDir, 0755, true);
    }
    $ext = strtolower($m[1]) === 'png' ? 'png' : (strtolower($m[1]) === 'webp' ? 'webp' : 'jpg');
    $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$attId);
    if ($safeId === '') $safeId = 'att-' . time();
    $fileName = $safeId . '.' . $ext;
    $fullPath = $auditDir . '/' . $fileName;
    if (@file_put_contents($fullPath, $decoded, LOCK_EX) !== false) {
        return 'data/audit/' . $fileName;
    }
    return $val;
}

function getClientIp() {
    $fwd = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    if ($fwd !== '') {
        $parts = explode(',', $fwd);
        $ip = trim($parts[0]);
    } else {
        $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
    }
    return preg_replace('/^::ffff:/', '', $ip);
}

function getIpSubnet($ip) {
    $clean = trim((string)$ip);
    if ($clean === '' || $clean === '::1' || $clean === '127.0.0.1') return 'localhost';
    $parts = explode('.', $clean);
    if (count($parts) === 4) {
        return $parts[0] . '.' . $parts[1] . '.' . $parts[2] . '.0/24';
    }
    return $clean;
}

function isIpAllowed($clientIp, $allowedList) {
    if (!is_array($allowedList) || count($allowedList) === 0) return true;
    $cleanClient = trim((string)$clientIp);
    if ($cleanClient === '') return false;
    $clientSubnet = getIpSubnet($cleanClient);
    foreach ($allowedList as $entry) {
        $cleanEntry = trim((string)$entry);
        if ($cleanEntry === '') continue;
        if ($cleanEntry === $cleanClient) return true;
        if (substr($cleanEntry, -5) === '.0/24' && $clientSubnet === $cleanEntry) return true;
        if (getIpSubnet($cleanEntry) === $clientSubnet) return true;
    }
    return false;
}

$route = '';
if (!empty($_GET['endpoint'])) {
    $route = trim((string)$_GET['endpoint'], '/');
} else {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $parsedUri = (string)parse_url($uri, PHP_URL_PATH);
    if (preg_match('#/api(?:/(.*))?$#', $parsedUri, $m)) {
        $route = trim((string)($m[1] ?? ''), '/');
    }
}

$rawBody = @file_get_contents('php://input');
$body = json_decode($rawBody ?: '', true);
if (!is_array($body)) {
    $body = is_array($_POST) ? $_POST : [];
}
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if (preg_match('#^mahasiswa/([^/]+)$#', $route, $mDel)) {
    $route = 'mahasiswa';
    if (!isset($_GET['nim'])) {
        $_GET['nim'] = urldecode($mDel[1]);
    }
}

switch ($route) {
    case 'auth/sso':
        $db = getDB();
        $rawInput = trim((string)($body['identifier'] ?? $body['nis'] ?? $body['email'] ?? $body['username'] ?? $body['switchUser'] ?? ''));
        $input = strtolower($rawInput);
        $password = trim((string)($body['password'] ?? $body['nisn'] ?? ''));
        $reqRole = strtolower(trim((string)($body['role'] ?? '')));

        $guru = $db['dosen'][0] ?? [
            "id" => "guru-sman",
            "nip" => "198501012015041001",
            "nama" => "Budi Santoso, S.Pd.",
            "email" => "guru@sman.sch.id",
            "password" => "12345678",
            "departemen" => "SMAN 9 JENEPONTO",
            "assigned_matkul" => ["FIS12", "MAT12", "INF12"]
        ];

        $isGuruLogin = ($reqRole === 'guru' || $reqRole === 'dosen') ||
                       ($input === 'guru@sman.sch.id' || $input === 'guru' || $input === 'dosen' || $input === '198501012015041001') ||
                       (strpos($input, 'guru') !== false || strpos($input, 'wali') !== false || strpos($input, 'budi') !== false);

        if ($isGuruLogin) {
            if ($password !== '12345678' && $password !== ($guru['password'] ?? '12345678')) {
                http_response_code(401);
                echo json_encode(["error" => "Kata sandi Guru salah. Gunakan sandi uji coba: 12345678"]);
                exit;
            }
            $courses = array_values($db['jadwal'] ?? []);
            echo json_encode([
                "success" => true,
                "role" => "guru",
                "user" => $guru,
                "assigned_courses" => $courses
            ]);
            exit;
        }

        if ($rawInput === '') {
            http_response_code(400);
            echo json_encode(["error" => "Masukkan Nama Siswa."]);
            exit;
        }

        $foundSiswa = findStudentMatch($db['mahasiswa'] ?? [], $rawInput);
        if ($foundSiswa) {
            $expectedPw = trim((string)($foundSiswa['password'] ?? '12345678'));
            if ($password !== $expectedPw) {
                http_response_code(401);
                echo json_encode(["error" => "Kata sandi salah untuk " . ($foundSiswa['nama'] ?? 'Siswa') . "! Gunakan sandi: $expectedPw."]);
                exit;
            }
            $nisVal = $foundSiswa['nis'] ?? $foundSiswa['nim'];
            $foundSiswa['nim'] = $nisVal;
            $foundSiswa['nis'] = $nisVal;
            $foundSiswa['nisn'] = trim((string)($foundSiswa['nisn'] ?? ''));
            echo json_encode(["success" => true, "role" => "siswa", "user" => $foundSiswa]);
            exit;
        }

        http_response_code(401);
        echo json_encode(["error" => "Nama siswa belum terdaftar. Gunakan nama dari 5 siswa terdaftar (Alvyn Cahya Kusuma, Nayaka Arkana Mahya Wisesa, Muhammad Athar Agitama, Andika Galuh Pramudya, atau Aedrian Khaidarkarrar Hadhyan)."]);
        exit;

    case 'config':
        $db = getDB();
        if ($method === 'POST') {
            $db['config']['supabaseUrl'] = $body['supabaseUrl'] ?? '';
            $db['config']['supabaseAnonKey'] = $body['supabaseAnonKey'] ?? '';
            saveDB($db);
            echo json_encode(["success" => true, "config" => $db['config']]);
            exit;
        }
        $cfgOut = $db['config'] ?? ["supabaseUrl" => "", "supabaseAnonKey" => ""];
        $envMapsKey = getenv('VITE_GOOGLE_MAPS_API_KEY');
        if (!$envMapsKey && isset($_SERVER['VITE_GOOGLE_MAPS_API_KEY'])) {
            $envMapsKey = $_SERVER['VITE_GOOGLE_MAPS_API_KEY'];
        }
        $cfgOut['googleMapsApiKey'] = $envMapsKey ? trim((string)$envMapsKey) : '';
        echo json_encode($cfgOut);
        exit;

    case 'network/my-ip':
        $ip = getClientIp();
        echo json_encode([
            "ip" => $ip,
            "subnet" => getIpSubnet($ip)
        ]);
        exit;

    case 'lokasi/sekolah':
        $db = getDB();
        if ($method === 'POST') {
            $hasCoords = isset($body['lat'], $body['lng']) && $body['lat'] !== '' && $body['lng'] !== '' && is_numeric($body['lat']) && is_numeric($body['lng']);
            $lat = $hasCoords ? round((float)$body['lat'], 7) : null;
            $lng = $hasCoords ? round((float)$body['lng'], 7) : null;
            $radius = max(25, min(5000, (int)($body['radius_meter'] ?? 150)));
            $rawAllowed = $body['allowed_ips'] ?? ($db['lokasi_sekolah']['allowed_ips'] ?? []);
            $allowedIps = [];
            if (is_array($rawAllowed)) {
                foreach ($rawAllowed as $ipItem) {
                    $cleanItem = trim((string)$ipItem);
                    if ($cleanItem !== '') $allowedIps[] = $cleanItem;
                }
            }
            $db['lokasi_sekolah'] = [
                "nama" => trim((string)($body['nama'] ?? 'SMAN 9 JENEPONTO')),
                "alamat" => trim((string)($body['alamat'] ?? '')),
                "place_id" => trim((string)($body['place_id'] ?? '')),
                "lat" => $lat,
                "lng" => $lng,
                "radius_meter" => $radius,
                "mode_validasi_lokasi" => (($body['mode_validasi_lokasi'] ?? '') === 'wajib_dalam_area') ? 'wajib_dalam_area' : 'catat',
                "blokir_fake_gps" => !empty($body['blokir_fake_gps']),
                "wajib_wifi_sekolah" => !empty($body['wajib_wifi_sekolah']),
                "allowed_ips" => $allowedIps,
                "updated_at" => date('c')
            ];
            saveDB($db);
            echo json_encode(["success" => true, "lokasi_sekolah" => $db['lokasi_sekolah']]);
            exit;
        }
        echo json_encode($db['lokasi_sekolah'] ?? [
            "nama" => "SMAN 9 JENEPONTO",
            "alamat" => "",
            "place_id" => "",
            "lat" => null,
            "lng" => null,
            "radius_meter" => 150,
            "mode_validasi_lokasi" => "catat",
            "blokir_fake_gps" => false,
            "wajib_wifi_sekolah" => false,
            "allowed_ips" => [],
            "updated_at" => null
        ]);
        exit;

    case 'dosen/jadwal':
        $db = getDB();
        if ($method === 'POST') {
            $kode = strtoupper(trim($body['kode_matkul'] ?? "FIS12"));
            $newSched = [
                "id" => "sched-" . time(),
                "dosen_id" => $body['dosen_id'] ?? "guru-sman",
                "kode_matkul" => $kode,
                "nama_matkul" => trim($body['nama_matkul'] ?? $kode),
                "kelas" => trim($body['kelas'] ?? "XII IPA 1"),
                "hari" => $body['hari'] ?? "Senin",
                "jam_mulai" => $body['jam_mulai'] ?? "07:30",
                "jam_selesai" => $body['jam_selesai'] ?? "09:00",
                "ruang" => $body['ruang'] ?? "R. XII-1",
                "sks" => (int)($body['sks'] ?? 2)
            ];
            $filteredJadwal = [];
            foreach ($db['jadwal'] ?? [] as $j) {
                if (strtoupper(trim($j['kode_matkul'] ?? '')) !== $kode) {
                    $filteredJadwal[] = $j;
                }
            }
            $filteredJadwal[] = $newSched;
            $db['jadwal'] = $filteredJadwal;
            saveDB($db);
            echo json_encode(["success" => true, "jadwal" => $newSched]);
            exit;
        }
        echo json_encode([
            "dosen" => $db['dosen'][0] ?? null,
            "jadwal" => $db['jadwal'] ?? []
        ]);
        exit;

    case 'sesi/aktif':
        $db = getDB();
        $kode = strtoupper(trim($_GET['kode_matkul'] ?? ''));
        $found = null;
        $activeSessions = [];
        foreach ($db['sesi_aktif'] ?? [] as $s) {
            if (($s['status'] ?? '') === 'aktif') {
                $activeSessions[] = $s;
                if (!$found && (!$kode || strtoupper(trim($s['kode_matkul'] ?? '')) === $kode)) {
                    $found = $s;
                }
            }
        }
        echo json_encode([
            "activeSession" => $found,
            "activeSessions" => $activeSessions
        ]);
        exit;

    case 'sesi/mulai':
        $db = getDB();
        $kode = strtoupper(trim($body['kode_matkul'] ?? 'FIS12'));
        $courseMeta = null;
        foreach ($db['jadwal'] ?? [] as $j) {
            if (strtoupper(trim($j['kode_matkul'] ?? '')) === $kode) {
                $courseMeta = $j;
                break;
            }
        }
        $newSession = [
            "kode_matkul" => $kode,
            "nama_matkul" => $body['nama_matkul'] ?? ($courseMeta['nama_matkul'] ?? $kode),
            "kelas" => $body['kelas'] ?? ($courseMeta['kelas'] ?? "XII IPA 1"),
            "dosen_id" => $body['dosen_id'] ?? "guru-sman",
            "dosen_nama" => $body['dosen_nama'] ?? "Budi Santoso, S.Pd.",
            "status" => "aktif",
            "mode" => $body['mode'] ?? "luring",
            "tanggal" => date('Y-m-d'),
            "jam_mulai" => $body['jam_mulai'] ?? ($courseMeta['jam_mulai'] ?? date('H:i')),
            "jam_selesai" => $body['jam_selesai'] ?? ($courseMeta['jam_selesai'] ?? ''),
            "toleransi_menit" => (int)($body['toleransi_menit'] ?? 15),
            "ruang" => $body['ruang'] ?? ($courseMeta['ruang'] ?? "R. XII-1"),
            "started_at" => date('c')
        ];
        $filtered = [];
        foreach ($db['sesi_aktif'] ?? [] as $s) {
            if (strtoupper(trim($s['kode_matkul'] ?? '')) !== $kode) {
                $filtered[] = $s;
            }
        }
        $filtered[] = $newSession;
        $db['sesi_aktif'] = $filtered;
        saveDB($db);
        echo json_encode(["success" => true, "session" => $newSession]);
        exit;

    case 'sesi/tutup':
        $db = getDB();
        $kode = strtoupper(trim($body['kode_matkul'] ?? 'FIS12'));
        foreach ($db['sesi_aktif'] as &$s) {
            if (strtoupper(trim($s['kode_matkul'] ?? '')) === $kode) {
                $s['status'] = 'ditutup';
                $s['mode'] = 'luring';
                $s['closed_at'] = date('c');
            }
        }
        saveDB($db);
        echo json_encode(["success" => true, "message" => "Sesi pelajaran berhasil ditutup."]);
        exit;

    case 'sesi/mode':
        $db = getDB();
        $kode = strtoupper(trim($body['kode_matkul'] ?? 'FIS12'));
        $mode = $body['mode'] ?? 'daring';
        $courseMeta = null;
        foreach ($db['jadwal'] ?? [] as $j) {
            if (strtoupper(trim($j['kode_matkul'] ?? '')) === $kode) {
                $courseMeta = $j;
                break;
            }
        }
        $defaultRoom = $courseMeta['ruang'] ?? 'R. XII-1';
        $found = null;
        if (!isset($db['sesi_aktif']) || !is_array($db['sesi_aktif'])) {
            $db['sesi_aktif'] = [];
        }
        foreach ($db['sesi_aktif'] as &$s) {
            if (strtoupper(trim($s['kode_matkul'] ?? '')) === $kode && ($s['status'] ?? '') === 'aktif') {
                $s['mode'] = $mode;
                $s['ruang'] = ($mode === 'daring') ? 'Kelas PJJ / Daring (Webcam Siswa)' : $defaultRoom;
                $found = $s;
                break;
            }
        }
        if (!$found) {
            $found = [
                "kode_matkul" => $kode,
                "nama_matkul" => $courseMeta['nama_matkul'] ?? $kode,
                "kelas" => $courseMeta['kelas'] ?? "XII IPA 1",
                "dosen_id" => "guru-sman",
                "dosen_nama" => "Budi Santoso, S.Pd.",
                "status" => "aktif",
                "tanggal" => date('Y-m-d'),
                "jam_mulai" => $courseMeta['jam_mulai'] ?? "07:30",
                "jam_selesai" => $courseMeta['jam_selesai'] ?? "09:00",
                "ruang" => ($mode === 'daring') ? 'Kelas PJJ / Daring (Webcam Siswa)' : $defaultRoom,
                "mode" => $mode,
                "toleransi_menit" => 15,
                "started_at" => date('c')
            ];
            $db['sesi_aktif'][] = $found;
        }
        saveDB($db);
        echo json_encode(["success" => true, "mode" => $mode, "session" => $found]);
        exit;

    case 'mahasiswa':
        $db = getDB();
        if ($method === 'POST') {
            $nim = trim((string)($body['nis'] ?? $body['nim'] ?? $body['npm'] ?? ''));
            if (!$nim) {
                http_response_code(400);
                echo json_encode(["error" => "NIS wajib diisi"]);
                exit;
            }
            $desc = $body['descriptor'] ?? $body['faceDescriptor'] ?? $body['face_descriptor'] ?? null;
            $photo = $body['photo_url'] ?? $body['foto_url'] ?? "";
            $jurusan = $body['jurusan'] ?? $body['prodi'] ?? "XII IPA 1";
            $nisnVal = trim((string)($body['nisn'] ?? ''));

            $exists = false;
            foreach ($db['mahasiswa'] as &$m) {
                if (($m['nim'] ?? '') === $nim || ($m['nis'] ?? '') === $nim) {
                    $m['nim'] = $nim;
                    $m['nis'] = $nim;
                    if ($nisnVal) {
                        $m['nisn'] = $nisnVal;
                    }
                    if (!empty($body['password'])) {
                        $m['password'] = trim((string)$body['password']);
                    } else if (empty($m['password'])) {
                        $m['password'] = '12345678';
                    }
                    $m['nama'] = $body['nama'] ?? $m['nama'];
                    $m['email'] = $body['email'] ?? $m['email'];
                    $m['prodi'] = $jurusan;
                    $m['jurusan'] = $jurusan;
                    if (!empty($body['remove_photo'])) {
                        $m['foto_url'] = "";
                        $m['photo_url'] = "";
                    } else if ($photo) {
                        $m['photo_url'] = $photo;
                    }
                    if ($desc) {
                        $m['faceDescriptor'] = $desc;
                        $m['descriptor'] = $desc;
                    }
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $newMhs = [
                    "id" => "siswa-" . time(),
                    "nim" => $nim,
                    "nis" => $nim,
                    "nisn" => $nisnVal ?: "0081234599",
                    "nama" => $body['nama'] ?? "Siswa SMA",
                    "email" => $body['email'] ?? ($nim . "@sman.sch.id"),
                    "password" => $nisnVal ?: "0081234599",
                    "prodi" => $jurusan,
                    "jurusan" => $jurusan,
                    "angkatan" => $body['angkatan'] ?? "2026",
                    "photo_url" => $photo,
                    "faceDescriptor" => $desc,
                    "descriptor" => $desc,
                    "created_at" => date('c')
                ];
                $db['mahasiswa'][] = $newMhs;
            }
            saveDB($db);
            echo json_encode(["success" => true, "message" => "Data siswa berhasil disimpan."]);
            exit;
        }
        if ($method === 'DELETE') {
            $nim = trim($_GET['nim'] ?? $_GET['nis'] ?? $body['nim'] ?? '');
            if ($nim) {
                $filtered = [];
                foreach ($db['mahasiswa'] as $m) {
                    if (($m['nim'] ?? '') !== $nim && ($m['nis'] ?? '') !== $nim) {
                        $filtered[] = $m;
                    }
                }
                $db['mahasiswa'] = $filtered;
                saveDB($db);
                echo json_encode(["success" => true, "message" => "Data siswa berhasil dihapus."]);
                exit;
            }
        }
        $normalizedList = [];
        foreach ($db['mahasiswa'] ?? [] as $m) {
            $d = $m['descriptor'] ?? $m['faceDescriptor'] ?? null;
            $p = $m['photo_url'] ?? $m['foto_url'] ?? "";
            $j = $m['jurusan'] ?? $m['prodi'] ?? "XII IPA 1";
            $nisVal = $m['nis'] ?? $m['nim'] ?? "";
            $m['nim'] = $nisVal;
            $m['nis'] = $nisVal;
            $m['nisn'] = $m['nisn'] ?? $m['password'] ?? "";
            $m['descriptor'] = $d;
            unset($m['faceDescriptor'], $m['foto_url']);
            $m['photo_url'] = $p;
            $m['jurusan'] = $j;
            $m['prodi'] = $j;
            $normalizedList[] = $m;
        }
        echo json_encode($normalizedList);
        exit;

    case 'kehadiran':
        $db = getDB();
        if ($method === 'POST') {
            $nim = trim((string)($body['nis'] ?? $body['nim'] ?? ''));
            $kode = strtoupper(trim((string)($body['kode_matkul'] ?? 'FIS12')));
            $tgl = $body['tanggal'] ?? date('Y-m-d');

            $isManual = isset($body['manual']) && $body['manual'];
            $metodeLower = strtolower($body['metode'] ?? '');
            $isDaringSubmission = !$isManual && (strpos($metodeLower, 'daring') !== false || strpos($metodeLower, 'pjj') !== false);
            if ($isDaringSubmission) {
                $hasActiveDaring = false;
                foreach ($db['sesi_aktif'] ?? [] as $s) {
                    if (strtoupper(trim($s['kode_matkul'] ?? '')) === $kode && ($s['status'] ?? '') === 'aktif' && ($s['mode'] ?? '') === 'daring') {
                        $hasActiveDaring = true;
                        break;
                    }
                }
                if (!$hasActiveDaring) {
                    http_response_code(403);
                    echo json_encode([
                        "success" => false,
                        "error" => "Presensi mandiri ditolak: Guru belum mengaktifkan Mode PJJ / Daring untuk kelas ini."
                    ]);
                    exit;
                }
            }

            $schoolLoc = $db['lokasi_sekolah'] ?? [];
            $hasUserCoords = isset($body['lokasi_lat'], $body['lokasi_lng']) && $body['lokasi_lat'] !== '' && $body['lokasi_lng'] !== '' && is_numeric($body['lokasi_lat']) && is_numeric($body['lokasi_lng']);
            $lokasiLat = $hasUserCoords ? round((float)$body['lokasi_lat'], 7) : null;
            $lokasiLng = $hasUserCoords ? round((float)$body['lokasi_lng'], 7) : null;
            $lokasiAkurasi = (isset($body['lokasi_akurasi']) && is_numeric($body['lokasi_akurasi'])) ? (int)round((float)$body['lokasi_akurasi']) : null;
            $jarakMeter = (isset($body['jarak_meter']) && is_numeric($body['jarak_meter'])) ? (int)round((float)$body['jarak_meter']) : null;
            $statusLokasi = (string)($body['status_lokasi'] ?? ($hasUserCoords ? 'GPS Terdeteksi' : 'Lokasi Tidak Aktif'));
            $lokasiLabel = (string)($body['lokasi_label'] ?? ($hasUserCoords ? ($lokasiLat . ', ' . $lokasiLng) : 'GPS belum aktif'));

            $hasSchoolCoords = isset($schoolLoc['lat'], $schoolLoc['lng']) && is_numeric($schoolLoc['lat']) && is_numeric($schoolLoc['lng']);
            $radiusMeter = (int)($schoolLoc['radius_meter'] ?? 150);

            if ($hasUserCoords && $hasSchoolCoords) {
                $jarakMeter = calcHaversineMeters($lokasiLat, $lokasiLng, (float)$schoolLoc['lat'], (float)$schoolLoc['lng']);
                $inRadius = ($jarakMeter <= $radiusMeter);
                $statusLokasi = $inRadius ? 'Dalam Area Sekolah' : ($isDaringSubmission ? 'PJJ / Di Luar Sekolah' : 'Di Luar Area Sekolah');
                $distFormatted = ($jarakMeter < 1000) ? ($jarakMeter . ' m') : (number_format($jarakMeter / 1000, 2) . ' km');
                $lokasiLabel = $distFormatted . ' dari ' . ($schoolLoc['nama'] ?? 'SMAN 9 JENEPONTO');

                if (!$isManual && !$isDaringSubmission && (($schoolLoc['mode_validasi_lokasi'] ?? 'catat') === 'wajib_dalam_area') && !$inRadius) {
                    http_response_code(403);
                    echo json_encode([
                        "success" => false,
                        "error" => "Presensi kamera ditolak: Jarak ($lokasiLabel) di luar radius area sekolah ($radiusMeter m)."
                    ]);
                    exit;
                }
            } else if (!$isManual && !$isDaringSubmission && (($schoolLoc['mode_validasi_lokasi'] ?? 'catat') === 'wajib_dalam_area') && $hasSchoolCoords && !$hasUserCoords) {
                http_response_code(403);
                echo json_encode([
                    "success" => false,
                    "error" => "Presensi ditolak: Aktifkan GPS perangkat untuk memverifikasi lokasi di area sekolah."
                ]);
                exit;
            }

            $clientIp = getClientIp();
            $clientSubnet = getIpSubnet($clientIp);
            $gpsTelemetry = (isset($body['gps_telemetry']) && is_array($body['gps_telemetry'])) ? $body['gps_telemetry'] : [];
            $gpsFlags = [];
            if (isset($body['gps_flags']) && is_array($body['gps_flags'])) {
                foreach ($body['gps_flags'] as $f) $gpsFlags[] = (string)$f;
            } else if (isset($gpsTelemetry['flags']) && is_array($gpsTelemetry['flags'])) {
                foreach ($gpsTelemetry['flags'] as $f) $gpsFlags[] = (string)$f;
            }
            $gpsTrustScore = null;
            if (isset($body['gps_trust_score']) && is_numeric($body['gps_trust_score'])) {
                $gpsTrustScore = (int)round((float)$body['gps_trust_score']);
            } else if (isset($gpsTelemetry['trustScore']) && is_numeric($gpsTelemetry['trustScore'])) {
                $gpsTrustScore = (int)round((float)$gpsTelemetry['trustScore']);
            } else if ($hasUserCoords) {
                $gpsTrustScore = 100;
            }

            if (!$isManual && $hasUserCoords) {
                $latestPrev = null;
                $latestTs = 0;
                foreach ($db['kehadiran'] ?? [] as $prevK) {
                    if ((($prevK['nim'] ?? '') === $nim || ($prevK['nis'] ?? '') === $nim) && ($prevK['tanggal'] ?? '') === $tgl && isset($prevK['lokasi_lat'], $prevK['lokasi_lng']) && is_numeric($prevK['lokasi_lat']) && !empty($prevK['created_at'])) {
                        $ts = strtotime((string)$prevK['created_at']);
                        if ($ts && $ts > $latestTs) {
                            $latestTs = $ts;
                            $latestPrev = $prevK;
                        }
                    }
                }
                if ($latestPrev && $latestTs > 0) {
                    $dtSec = max(1, time() - $latestTs);
                    if ($dtSec <= 1800) {
                        $jumpM = calcHaversineMeters((float)$latestPrev['lokasi_lat'], (float)$latestPrev['lokasi_lng'], $lokasiLat, $lokasiLng);
                        $speedKmh = ($jumpM / 1000) / ($dtSec / 3600);
                        if ($jumpM >= 1500 && $speedKmh > 140) {
                            $gpsFlags[] = "Lonjakan lokasi antar absen ({$jumpM} m dalam {$dtSec} dtk ≈ " . round($speedKmh) . " km/jam)";
                            $gpsTrustScore = max(0, ($gpsTrustScore ?? 100) - 55);
                        }
                    }
                }
            }

            $allowedIps = is_array($schoolLoc['allowed_ips'] ?? null) ? $schoolLoc['allowed_ips'] : [];
            $wajibWifi = !empty($schoolLoc['wajib_wifi_sekolah']);
            if (!$isManual && !$isDaringSubmission && $wajibWifi && count($allowedIps) > 0 && !isIpAllowed($clientIp, $allowedIps)) {
                http_response_code(403);
                echo json_encode([
                    "success" => false,
                    "error" => "Presensi ditolak: Perangkat ($clientSubnet) tidak terhubung ke Wi-Fi resmi " . ($schoolLoc['nama'] ?? 'SMAN 9 JENEPONTO') . "."
                ]);
                exit;
            }

            $indikasiFakeGps = !empty($body['indikasi_fake_gps']) || !empty($gpsTelemetry['suspicious']) || ($gpsTrustScore !== null && $gpsTrustScore < 65);
            if (!$isManual && !empty($schoolLoc['blokir_fake_gps']) && $indikasiFakeGps) {
                http_response_code(403);
                echo json_encode([
                    "success" => false,
                    "error" => "Presensi ditolak oleh Anti-Fake GPS: " . ($gpsFlags[0] ?? "Terdeteksi manipulasi koordinat GPS.")
                ]);
                exit;
            }

            foreach ($db['kehadiran'] as &$k) {
                if (($k['nim'] ?? '') === $nim && strtoupper(trim($k['kode_matkul'] ?? '')) === $kode && ($k['tanggal'] ?? '') === $tgl) {
                    if ($isManual && !empty($body['status'])) {
                        $k['status'] = $body['status'];
                        $k['waktu'] = date('H:i:s');
                        $k['keterangan'] = "Diubah manual oleh Guru (" . date('H:i') . ")";
                        saveDB($db);
                        echo json_encode(["success" => true, "updated" => true, "message" => "Status berhasil diperbarui.", "data" => $k]);
                        exit;
                    }
                    $rawIncomingPhoto = $body['foto_audit'] ?? ($body['photo_url'] ?? '');
                    if (!empty($rawIncomingPhoto)) {
                        $incomingPhoto = persistAuditPhoto($rawIncomingPhoto, $k['id'] ?? ('att-' . time()));
                        $k['status'] = $body['status'] ?? ($k['status'] ?? 'Hadir');
                        if (!empty($body['metode'])) $k['metode'] = $body['metode'];
                        if (!empty($body['keterangan'])) $k['keterangan'] = $body['keterangan'];
                        $k['foto_audit'] = $incomingPhoto;
                        unset($k['photo_url']);
                        $k['confidence'] = (float)($body['confidence'] ?? ($k['confidence'] ?? 98));
                        $k['waktu'] = $body['waktu'] ?? date('H:i:s');
                        if ($hasUserCoords) {
                            $k['lokasi_lat'] = $lokasiLat;
                            $k['lokasi_lng'] = $lokasiLng;
                            $k['lokasi_akurasi'] = $lokasiAkurasi;
                            $k['jarak_meter'] = $jarakMeter;
                            $k['status_lokasi'] = $statusLokasi;
                            $k['lokasi_label'] = $lokasiLabel;
                        }
                        $k['indikasi_fake_gps'] = $indikasiFakeGps;
                        $k['gps_trust_score'] = $gpsTrustScore;
                        $k['gps_flags'] = $gpsFlags;
                        $k['client_ip_prefix'] = $clientSubnet;
                        saveDB($db);
                        echo json_encode(["success" => true, "updated" => true, "message" => "Presensi dan foto bukti pemindai berhasil diperbarui.", "data" => $k]);
                        exit;
                    }
                    echo json_encode([
                        "success" => true,
                        "duplicate" => true,
                        "message" => "Sudah melakukan presensi sebelumnya untuk mata pelajaran dan tanggal ini.",
                        "data" => $k
                    ]);
                    exit;
                }
            }
            unset($k);

            $newAttId = "att-" . time() . "-" . rand(100, 999);
            $rawSavedPhoto = $body['foto_audit'] ?? ($body['photo_url'] ?? '');
            $savedPhoto = persistAuditPhoto($rawSavedPhoto, $newAttId);
            $isDaringPayload = strpos($metodeLower, 'daring') !== false || strpos($metodeLower, 'pjj') !== false;
            $newAtt = [
                "id" => $newAttId,
                "nim" => $nim,
                "nis" => $nim,
                "nama" => $body['nama'] ?? "",
                "status" => $body['status'] ?? "Hadir",
                "confidence" => (float)($body['confidence'] ?? 95),
                "waktu" => $body['waktu'] ?? date('H:i:s'),
                "tanggal" => $tgl,
                "kode_matkul" => $kode,
                "nama_matkul" => $body['nama_matkul'] ?? "Fisika",
                "metode" => $body['metode'] ?? ($isDaringPayload ? 'Daring / PJJ (Webcam Mandiri)' : 'Kamera Kelas Tatap Muka'),
                "keterangan" => $body['keterangan'] ?? ($isDaringPayload ? 'Hadir (Daring / Webcam Mandiri)' : 'Presensi Kamera Kelas'),
                "foto_audit" => $savedPhoto,
                "lokasi_lat" => $lokasiLat,
                "lokasi_lng" => $lokasiLng,
                "lokasi_akurasi" => $lokasiAkurasi,
                "jarak_meter" => $jarakMeter,
                "status_lokasi" => $statusLokasi,
                "lokasi_label" => $lokasiLabel,
                "indikasi_fake_gps" => $indikasiFakeGps,
                "gps_trust_score" => $gpsTrustScore,
                "gps_flags" => $gpsFlags,
                "client_ip_prefix" => $clientSubnet,
                "created_at" => date('c')
            ];
            $db['kehadiran'][] = $newAtt;
            saveDB($db);
            echo json_encode(["success" => true, "message" => "Presensi siswa berhasil dicatat.", "data" => $newAtt]);
            exit;
        }
        $kode = strtoupper(trim($_GET['kode_matkul'] ?? ''));
        $tgl = $_GET['tanggal'] ?? '';
        $res = [];
        foreach ($db['kehadiran'] ?? [] as $k) {
            $matchKode = (!$kode || strtoupper(trim($k['kode_matkul'] ?? '')) === $kode);
            $matchTgl = (!$tgl || ($k['tanggal'] ?? '') === $tgl);
            if ($matchKode && $matchTgl) {
                $res[] = $k;
            }
        }
        echo json_encode(array_values($res));
        exit;

    case 'izin':
        $db = getDB();
        $kode = strtoupper(trim($_GET['kode_matkul'] ?? ''));
        $res = [];
        foreach ($db['pengajuan_izin'] ?? [] as $iz) {
            $studentName = (string)($iz['nama'] ?? ($iz['nama_mahasiswa'] ?? 'Siswa SMA'));
            $izKode = strtoupper(trim($iz['kode_matkul'] ?? 'FIS12'));
            $courseMeta = null;
            foreach ($db['jadwal'] ?? [] as $j) {
                if (strtoupper(trim($j['kode_matkul'] ?? '')) === $izKode) {
                    $courseMeta = $j;
                    break;
                }
            }
            $iz['kode_matkul'] = $izKode;
            $iz['nama_matkul'] = $iz['nama_matkul'] ?? ($courseMeta['nama_matkul'] ?? $izKode);
            $iz['nama'] = $studentName;
            $iz['nama_mahasiswa'] = $studentName;
            if (!$kode || $kode === 'ALL' || $izKode === $kode) {
                $res[] = $iz;
            }
        }
        echo json_encode(array_values($res));
        exit;

    case 'izin/pengajuan':
        $db = getDB();
        $studentName = trim((string)($body['nama'] ?? ($body['nama_mahasiswa'] ?? 'Siswa SMA')));
        $kode = strtoupper(trim($body['kode_matkul'] ?? 'FIS12'));
        $courseMeta = null;
        foreach ($db['jadwal'] ?? [] as $j) {
            if (strtoupper(trim($j['kode_matkul'] ?? '')) === $kode) {
                $courseMeta = $j;
                break;
            }
        }
        $newIzin = [
            "id" => $body['id'] ?? ("izin-" . time()),
            "nim" => trim((string)($body['nis'] ?? $body['nim'] ?? '')),
            "nama" => $studentName,
            "nama_mahasiswa" => $studentName,
            "kode_matkul" => $kode,
            "nama_matkul" => $body['nama_matkul'] ?? ($courseMeta['nama_matkul'] ?? $kode),
            "kelas" => $body['kelas'] ?? ($courseMeta['kelas'] ?? "XII IPA 1"),
            "jenis" => $body['jenis'] ?? 'Sakit',
            "alasan" => $body['alasan'] ?? '',
            "file_url" => $body['file_url'] ?? '',
            "file_name" => $body['file_name'] ?? 'Surat_Izin_OrangTua.pdf',
            "status" => "pending",
            "tanggal" => $body['tanggal'] ?? date('Y-m-d'),
            "catatan_dosen" => '',
            "submitted_at" => date('c')
        ];
        array_unshift($db['pengajuan_izin'], $newIzin);
        saveDB($db);
        echo json_encode(["success" => true, "data" => $newIzin]);
        exit;

    case 'izin/review':
        $db = getDB();
        $id = $body['id'] ?? '';
        $status = $body['status'] ?? (($body['action'] ?? '') === 'reject' ? 'rejected' : 'approved');
        $catatan = $body['catatan_dosen'] ?? '';
        $found = null;
        foreach ($db['pengajuan_izin'] as &$iz) {
            if ($iz['id'] === $id) {
                $iz['status'] = $status;
                $iz['catatan_dosen'] = $catatan;
                $iz['reviewed_at'] = date('c');
                $found = $iz;
                break;
            }
        }
        if ($found && $status === 'approved') {
            $db['kehadiran'][] = [
                "id" => "att-izin-" . time(),
                "nim" => $found['nim'],
                "nis" => $found['nim'],
                "nama" => $found['nama'],
                "status" => $found['jenis'] ?? "Izin",
                "confidence" => 100,
                "waktu" => date('H:i:s'),
                "tanggal" => $found['tanggal'],
                "kode_matkul" => $found['kode_matkul'],
                "nama_matkul" => $found['nama_matkul'],
                "keterangan" => "Disetujui Guru: " . ($catatan ?: $found['jenis']),
                "created_at" => date('c')
            ];
        }
        saveDB($db);
        echo json_encode(["success" => true, "message" => "Status pengajuan diperbarui."]);
        exit;

    case 'mahasiswa/riwayat':
        $db = getDB();
        $nim = trim($_GET['nis'] ?? $_GET['nim'] ?? '');
        $allAtt = $db['kehadiran'] ?? [];
        $allIzins = $db['pengajuan_izin'] ?? [];
        $history = [];
        $izins = [];

        foreach ($allAtt as $k) {
            if (($k['nim'] ?? '') === $nim || ($k['nis'] ?? '') === $nim) $history[] = $k;
        }
        foreach ($allIzins as $iz) {
            if (($iz['nim'] ?? '') === $nim || ($iz['nis'] ?? '') === $nim) $izins[] = $iz;
        }

        $courses = !empty($db['jadwal']) ? $db['jadwal'] : [[
            "kode_matkul" => "FIS12",
            "nama_matkul" => "Fisika",
            "kelas" => "XII IPA 1",
            "hari" => "Kamis",
            "jam_mulai" => "07:30",
            "jam_selesai" => "09:00",
            "ruang" => "R. XII-1",
            "sks" => 2
        ]];

        $courseStats = [];
        foreach ($courses as $c) {
            $kode = strtoupper(trim($c['kode_matkul'] ?? 'FIS12'));
            $sessionDates = [];
            foreach ($allAtt as $k) {
                if (strtoupper(trim($k['kode_matkul'] ?? 'FIS12')) === $kode && !empty($k['tanggal'])) {
                    $sessionDates[$k['tanggal']] = true;
                }
            }
            foreach ($db['sesi_aktif'] ?? [] as $s) {
                if (strtoupper(trim($s['kode_matkul'] ?? '')) === $kode && !empty($s['tanggal'])) {
                    $sessionDates[$s['tanggal']] = true;
                }
            }

            $hadirCount = 0;
            $terlambatCount = 0;
            foreach ($history as $h) {
                if (strtoupper(trim($h['kode_matkul'] ?? 'FIS12')) === $kode) {
                    if (($h['status'] ?? '') === 'Hadir' || ($h['status'] ?? '') === 'Terlambat') {
                        $hadirCount++;
                    }
                    if (($h['status'] ?? '') === 'Terlambat') {
                        $terlambatCount++;
                    }
                }
            }

            $courseIzinTotal = 0;
            $approvedIzinCount = 0;
            foreach ($izins as $iz) {
                if (strtoupper(trim($iz['kode_matkul'] ?? 'FIS12')) === $kode) {
                    $courseIzinTotal++;
                    if (($iz['status'] ?? '') === 'approved') {
                        $approvedIzinCount++;
                    }
                }
            }

            $sesiTerlaksana = count($sessionDates);
            $persentase = $sesiTerlaksana > 0
                ? min(100, round((($hadirCount + $approvedIzinCount) / $sesiTerlaksana) * 100))
                : 0;

            $syaratUas = 'Status: Belum Ada Sesi Kelas';
            $statusBadge = 'bg-slate-100 text-slate-700';
            if ($sesiTerlaksana > 0) {
                $syaratUas = $persentase >= 80
                    ? 'Status: Memenuhi Syarat Ujian Akhir (≥80%)'
                    : 'Status: Belum Memenuhi Syarat Ujian (<80%)';
                $statusBadge = $persentase >= 80
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-rose-100 text-rose-800';
            }

            $jamStr = (!empty($c['jam_mulai']) && !empty($c['jam_selesai']))
                ? ($c['jam_mulai'] . ' - ' . $c['jam_selesai'] . ' WIB')
                : '07:30 - 09:00 WIB';

            $courseStats[] = [
                "kode_matkul" => $kode,
                "nama_matkul" => $c['nama_matkul'] ?? $kode,
                "kelas" => $c['kelas'] ?? 'XII IPA 1',
                "hari" => $c['hari'] ?? 'Senin',
                "jam" => $jamStr,
                "ruang" => $c['ruang'] ?? 'R. XII-1',
                "total_pertemuan_semester" => 16,
                "sesi_terlaksana" => $sesiTerlaksana,
                "hadir" => $hadirCount,
                "terlambat" => $terlambatCount,
                "izin_sakit" => $courseIzinTotal,
                "persentase" => $persentase,
                "syarat_uas" => $syaratUas,
                "status_badge" => $statusBadge
            ];
        }

        echo json_encode([
            "success" => true,
            "courses" => array_values($courses),
            "course_stats" => $courseStats,
            "records" => array_values($history),
            "kehadiran" => array_values($history),
            "leave_requests" => array_values($izins),
            "izin" => array_values($izins)
        ]);
        exit;

    case 'reset':
        $db = getDB();
        $tgl = date('Y-m-d');
        $filtered = [];
        foreach ($db['kehadiran'] as $k) {
            if (($k['tanggal'] ?? '') !== $tgl) {
                $filtered[] = $k;
            }
        }
        $db['kehadiran'] = $filtered;
        saveDB($db);
        echo json_encode(["success" => true, "message" => "Data presensi hari ini berhasil direset."]);
        exit;

    default:
        echo json_encode([
            "status" => "online",
            "message" => "SMA Smart Face Attendance API (cPanel PHP)",
            "php_version" => PHP_VERSION,
            "db_exists" => file_exists($dbPath),
            "db_writable" => is_writable($dbPath) || is_writable(dirname($dbPath)),
            "guru" => "Budi Santoso, S.Pd.",
            "mapel" => "Multi-Mata Pelajaran SMA"
        ]);
        exit;
}
