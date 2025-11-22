<?php
require_once 'session.php';

logout();
header('Location: ../index.php?logged_out=1');
exit;
