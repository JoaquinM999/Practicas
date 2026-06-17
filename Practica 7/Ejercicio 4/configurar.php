<?php
if (isset($_POST['titular'])) {
    setcookie("titular_fav", $_POST['titular'], time() + (86400 * 30), "/");
}
header("Location: index.php");
?>