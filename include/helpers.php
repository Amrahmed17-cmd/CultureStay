<?php
require_once __DIR__ . '/connect.php';

if (!defined('BASE_URL')){
    define('BASE_URL', '/CultureStay/');
}
if (!defined('MAX_UPLOAD_BYTES')) {
    define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024);
}
if (!defined('ALLOWED_IMAGE_TYPES')) {
    define('ALLOWED_IMAGE_TYPES', array('jpg', 'jpeg', 'png', 'webp'));
}

function e($value){ // safe value print in html
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function isPost()
{
    return $_SERVER['REQUEST_METHOD'] == 'POST';
}

function postValue($key)
{
    if (isset($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return '';
}

function setFlash($type, $text)
{
    $_SESSION['flash'] = array('type' => $type, 'text' => $text);
}

function showFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo '<div class="alert alert-' . e($flash['type']) . '">';
        echo e($flash['text']);
        echo '</div>';
        unset($_SESSION['flash']);
    }
}
function setErrors($errors)
{
    $_SESSION['errors'] = $errors;
}

function getError($field)
{
    if (isset($_SESSION['errors'][$field])) {
        return $_SESSION['errors'][$field];
    }
    return '';
}

function setOld($data)
{
    unset($data['password']);
    unset($data['password_confirm']);
    $_SESSION['old'] = $data;
}

function old($field, $default = '')
{
    if (isset($_SESSION['old'][$field])) {
        return $_SESSION['old'][$field];
    }
    return $default;
}

function clearFormState()
{
    unset($_SESSION['errors']);
    unset($_SESSION['old']);
}

function statusBadge($status)
{
    $class = 'secondary';

    if ($status == 'pending' || $status == 'open') {
        $class = 'warning';
    } elseif ($status == 'approved' || $status == 'accepted' || $status == 'resolved') {
        $class = 'success';
    } elseif ($status == 'rejected' || $status == 'refused') {
        $class = 'danger';
    } elseif ($status == 'completed') {
        $class = 'info';
    }

    return '<span class="badge bg-' . $class . '">' . e(ucfirst($status)) . '</span>';
}

function excerpt($text, $length = 120)
{
    // mb_ functions count letters, so Arabic or accented text is never cut in the middle of a letter
    if (mb_strlen((string)$text, 'UTF-8') <= $length) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $length, 'UTF-8')) . '...';
}

function formatDate($date)
{
    if (empty($date)) {
        return '';
    }
    return date('d M Y', strtotime($date));
}

function nightsBetween($start, $end)
{
    $startTime = strtotime($start);
    $endTime = strtotime($end);
    return (int)(($endTime - $startTime) / 86400);
}

function starRating($avg)
{
    $filled = round($avg);
    if ($filled < 0) $filled = 0;
    if ($filled > 5) $filled = 5;
    return str_repeat('★', $filled) . str_repeat('☆', 5 - $filled);
}

// Stay photo: the uploaded file if it exists, otherwise the default room photo
function stayImage($stay)
{
    if (!empty($stay['main_image']) && file_exists(__DIR__ . '/../' . $stay['main_image'])) {
        return url($stay['main_image']);
    }
    return url('assets/images/stay-placeholder.jpg');
}

// Profile photo: the uploaded file if it exists, otherwise the default avatar
function avatarImage($path)
{
    if (!empty($path) && file_exists(__DIR__ . '/../' . $path)) {
        return url($path);
    }
    return url('assets/images/default-avatar.svg');
}

function uploadImage($file, $targetDir)
{
    if (!isset($file['error']) || $file['error'] != 0) {
        return null;
    }

    if ($file['size'] > MAX_UPLOAD_BYTES) {
        return null;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_TYPES)) {
        return null;
    }

    if (getimagesize($file['tmp_name']) == false) {
        return null;
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $newName = uniqid() . '.' . $extension;
    $destination = $targetDir . '/' . $newName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/profiles/' . $newName;
    }

    return null;
}
?>