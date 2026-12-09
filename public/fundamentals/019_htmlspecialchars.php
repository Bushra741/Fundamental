<?php


$name = "<script>alert('Hello');</script>";

echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

?>