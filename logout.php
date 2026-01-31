<?php
session_unset(); session_destroy();
require __DIR__.'/config.php';
session_unset(); session_destroy();
header('Location: ' . base_url('login.php'));
exit;
