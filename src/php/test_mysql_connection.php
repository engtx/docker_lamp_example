<?php
header('Content-Type: application/json');

$host = isset($_POST['host']) ? trim($_POST['host']) : '';
$port = isset($_POST['port']) ? (int)$_POST['port'] : 3306;
$user = isset($_POST['user']) ? $_POST['user'] : 'root';
$pass = isset($_POST['pass']) ? $_POST['pass'] : '';

if (!$host) {
    echo json_encode(['success' => false, 'error' => 'Missing host']);
    exit;
}

// Try to connect with a short timeout
$mysqli = mysqli_init();
if (!$mysqli) {
    echo json_encode(['success' => false, 'error' => 'Failed to initialize mysqli']);
    exit;
}

mysqli_options($mysqli, MYSQLI_OPT_CONNECT_TIMEOUT, 5);

$connected = @mysqli_real_connect($mysqli, $host, $user, $pass, '', $port);

if ($connected) {
    echo json_encode(['success' => true, 'msg' => 'Connected to ' . $host . ':' . $port]);
    mysqli_close($mysqli);
    exit;
} else {
    $err = mysqli_connect_error();
    $errno = mysqli_connect_errno();
    echo json_encode(['success' => false, 'error' => $err, 'errno' => $errno]);
    exit;
}

?>
