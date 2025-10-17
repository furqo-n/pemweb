<?php
session_start();
session_destroy();
// Redirect back to the login page. Gunakan path relatif yang benar.
header("Location: Latihan web 1.html");
exit;