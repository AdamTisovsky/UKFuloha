<?php
function setTitle($title = "Default Title") {
    echo "<title>" . htmlspecialchars($title) . "</title>";
}
?>