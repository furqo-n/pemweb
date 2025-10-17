<?php
session_start();

$username_valid = "unnes";
$password_valid = "admin";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === $username_valid && $password === $password_valid) {
        if (!isset($_SESSION['login']) || !is_array($_SESSION['login'])) {
            $_SESSION['login'] = [];
        }

        // Jangan simpan password plaintext di session
        $_SESSION['login'][] = [
            'username' => $username,
            'login_time' => date('Y-m-d H:i:s')
        ];

       // Escape output untuk mencegah XSS
       echo 'selamat datang: ' . htmlspecialchars($username, ENT_QUOTES, 'UTF-8')
           . ', anda sudah login sebanyak ' . count($_SESSION['login']) . ' kali.';

    echo '<br><a href="welcome.php">Go to welcome Page</a>';
    // Tombol untuk kembali ke halaman latihan
    echo ' <a href="Latihan web 1.html" class="btn" style="background:#0d6efd;color:#fff;padding:6px 12px;border-radius:4px;text-decoration:none;margin-left:8px;">Kembali</a>';

        // Tampilkan riwayat login (siapa dan jamnya)
        if (!empty($_SESSION['login'])) {
            echo '<h3>Riwayat login</h3>';
            echo '<table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th>No</th><th>Username</th><th>Waktu Login</th></tr>';
            $i = 0;
            foreach ($_SESSION['login'] as $entry) {
                $i++;
                $u = htmlspecialchars($entry['username'] ?? '', ENT_QUOTES, 'UTF-8');
                $t = htmlspecialchars($entry['login_time'] ?? '', ENT_QUOTES, 'UTF-8');
                echo "<tr><td>{$i}</td><td>{$u}</td><td>{$t}</td></tr>";
            }
            echo '</table>';
        }

    } else {
        echo 'Invalid username or password.';
    }
} else {
    echo 'Silakan login melalui form.';
}