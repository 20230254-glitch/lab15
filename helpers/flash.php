<?php
// Flash Message Helper

function set_flash($key, $message, $type = 'success')
{
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

function get_flash($key)
{
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

function display_flash()
{
    if (isset($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $key => $flash) {
            $type = $flash['type'] ?? 'success';
            $message = $flash['message'] ?? '';
            
            if ($type === 'success') {
                $alert_class = 'alert-success';
            } elseif ($type === 'error') {
                $alert_class = 'alert-danger';
            } elseif ($type === 'warning') {
                $alert_class = 'alert-warning';
            } else {
                $alert_class = 'alert-info';
            }
            
            echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($message);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            
            unset($_SESSION['flash'][$key]);
        }
    }
}
