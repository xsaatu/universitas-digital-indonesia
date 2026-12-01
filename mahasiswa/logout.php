<?php
if(session_status()!==PHP_SESSION_ACTIVE)session_start();
unset($_SESSION['mahasiswa_id'],$_SESSION['mahasiswa_nim'],$_SESSION['mahasiswa_nama']);
session_regenerate_id(true);header('Location: login.php');exit;
