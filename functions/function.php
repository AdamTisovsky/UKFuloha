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
?>