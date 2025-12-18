<?php
session_start();
echo"ชื่อ-สกุล" . $_SESSION['username'];
echo"สิทธิ์" . $_SESSION['role'];
?>