<?php
setcookie("titular_fav", "", time() - 3600, "/");
header("Location: index.php");
?>