<?php

if (!isset($_POST['admin_login'])) {
  header("Location: index.php?error=not_admin");
  exit();
}
else {
  session_start();
  $_SESSION['admin_login'] = 'yes';
  // header("Location: index.php?admin=yes");
  header("Location: index_login.php");
  require 'admin_page.php';
  exit();
}
