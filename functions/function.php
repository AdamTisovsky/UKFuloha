<?php
function setTitle($title = "Default Title") {
    echo "<title>" . htmlspecialchars($title) . "</title>";
}

function redirect($url, $permanent = false) {
    if (!headers_sent()) {
        if ($permanent) {
            header("HTTP/1.1 301 Moved Permanently");
        }
        header("Location: " . $url);
        exit();
    } else {
        echo '<script type="text/javascript">';
        echo 'window.location.href="' . $url . '";';
        echo '</script>';
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url=' . $url . '" />';
        echo '</noscript>';
        exit();
    }
}

function saveFormData($data, $file = '../data/messages.txt') {

    $safeData = [];
    foreach ($data as $key => $value) {
        $safeData[$key] = htmlspecialchars($value);
    }

    $content = "";
    foreach ($safeData as $key => $value) {
        $content .= ucfirst($key) . ": $value\n";
    }
    $content .= "---\n";

    file_put_contents($file, $content, FILE_APPEND | LOCK_EX);
}
?>