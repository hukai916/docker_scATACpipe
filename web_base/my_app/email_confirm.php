<?php
if (!isset($_GET['email']) || !isset($_GET['token'])) {
  header("Location: signup.php?error=please_signup");
  exit();
}
else {
  require 'includes/dbh.inc.php';

  $sql = "SELECT uidUsers FROM users WHERE uidUsers = ? AND emailUsers = ? AND emailToken = ?";
  $stmt = mysqli_stmt_init($conn);
  if (!mysqli_stmt_prepare($stmt, $sql)) {
    header("Location: signup.php?error=sqlerror");
    exit();
  }
  else {
    mysqli_stmt_bind_param($stmt, "sss", $_GET['userid'], $_GET['email'], $_GET['token']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $resultCheck = mysqli_stmt_num_rows($stmt);
    if ($resultCheck > 0) {
      $sql = "UPDATE users SET isEmailVerified = 1 WHERE uidUsers = ? AND emailUsers = ? AND emailToken = ?";
      $stmt = mysqli_stmt_init($conn);
      if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("Location: signup.php?error=sqlerror");
        exit();
      }
      else {
        mysqli_stmt_bind_param($stmt, "sss", $_GET['userid'], $_GET['email'], $_GET['token']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        header("Location: index.php?verified=yes");
        exit();
      }
      exit();
    }
    else {
      echo "not verified";
    }
  }
}
