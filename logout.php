<?php
session_start();
session_destroy();
header('Location: /spudys/vistas/login.php');
exit;