<?php
session_start();
if (!isset($_GET['userid']) || !isset($_GET['token'])) {
  if (!(isset($_SESSION['uidUser']) && isset($_SESSION["token"]))) {
    header("Location: findPassword.php");
    exit();
  } else {
    // unset($_SESSION['uidUser']);
    // unset($_SESSION['token']);
    require "header.php";
  }
} else {
  require "header.php";
  $_SESSION['uidUser'] = $_GET['userid'];
  $_SESSION['token']   = $_GET['token'];
}

?>

<div id="main-div-signup">
 <div id="placeholder"></div>
 <!-- <img id="lock-img" src="images/lock.png"> -->
 <div id="findUserID-div">
   <h1 id="findUserID-h1">Reset Your Password:</h1>

   <form class="" action="includes/reset_password.inc.php" method="post">
     <h2 id="findUserID-h2">Enter your new password:</h2>
     <input class="login-input" type="password" name="pass1" placeholder="New password" required >

     <h2 id="findUserID-h2">Enter your new password again:</h2>
     <input class="login-input" type="password" name="pass2" placeholder="Repeat password" required >
     <br>
     <button id= "btn_signup" type="submit" name="submit_findUserID">Submit</button>
   </form>

   <div id="findUserIDRes">
   </div>
 </div>

 <div id="placeholder"></div>
</div>

<footer>
  <div id="footer-div1">
    <p style="padding:13px 20px;color:white;font-size:14px;">This is an official page of the University of Massachusetts Medical School</p>
    <p style="padding:5px 20px;color:white;font-size:13px;">Molecular, Cell and Cancer Biology (MCCB) • 364 Plantation Street Worcester, Massachusetts 01605<p>
    <p style="padding:5px 20px;color:white;font-size:13px;"><strong>Questions or Comments?</strong> Email: MCCBweb@umassmed.edu Phone: 508-856-8989</p>
  </div>
  <div id="footer-div2">
    <img src="images/umms_logo.jpg" alt="">
  </div>
</footer>

<script>
  let res = <?php
              if (isset($_SESSION["resetPass"])) {
                echo json_encode($_SESSION["resetPass"]);
                unset($_SESSION["resetPass"]);
              } else {
                echo "notSet";
              }
              ?>;
  if (res == "notMatch") {
    let div = document.querySelector("#findUserIDRes");
    let x = document.createElement("P");
    let t = document.createTextNode("Passwords don't match, please type again!");
    x.appendChild(t);
    div.appendChild(x);
  } else if (res == "notFound") {
    let div = document.querySelector("#findUserIDRes");
    let x = document.createElement("P");
    x.setAttribute("id", "findUserRes-p");
    let t = document.createTextNode("Record not found!");
    x.appendChild(t);
    div.appendChild(x);
  }
    else if (res == "success") {
      let div = document.querySelector("#findUserIDRes");
      let x = document.createElement("P");
      x.setAttribute("id", "findUserRes-p");
      // let t = document.createTextNode("Password has been changed successfully!\nPlease use your new password to <a href='index.php'>login</a>.");
      // x.appendChild(t);
      x.innerHTML = "Password has been changed successfully!<br>Please go <a href='index.php'>Home</a> with your new password to login.";
      div.appendChild(x);
  } else if (res == "failed") {
      let div = document.querySelector("#findUserIDRes");
      let x = document.createElement("P");
      x.setAttribute("id", "findUserRes-p");
      let t = document.createTextNode("Failed to change password, try again later!");
      x.appendChild(t);
      div.appendChild(x);
  }
</script>



<!-- // else {
//   require 'includes/dbh.inc.php';
//
//   $sql = "SELECT uidUsers FROM users WHERE uidUsers = ? AND emailUsers = ? AND emailToken = ?";
//   $stmt = mysqli_stmt_init($conn);
//   if (!mysqli_stmt_prepare($stmt, $sql)) {
//     header("Location: signup.php?error=sqlerror");
//     exit();
//   }
//   else {
//     mysqli_stmt_bind_param($stmt, "sss", $_GET['userid'], $_GET['email'], $_GET['token']);
//     mysqli_stmt_execute($stmt);
//     mysqli_stmt_store_result($stmt);
//     $resultCheck = mysqli_stmt_num_rows($stmt);
//     if ($resultCheck > 0) {
//       $sql = "UPDATE users SET isEmailVerified = 1 WHERE uidUsers = ? AND emailUsers = ? AND emailToken = ?";
//       $stmt = mysqli_stmt_init($conn);
//       if (!mysqli_stmt_prepare($stmt, $sql)) {
//         header("Location: signup.php?error=sqlerror");
//         exit();
//       }
//       else {
//         mysqli_stmt_bind_param($stmt, "sss", $_GET['userid'], $_GET['email'], $_GET['token']);
//         mysqli_stmt_execute($stmt);
//         mysqli_stmt_store_result($stmt);
//         header("Location: index.php?verified=yes");
//         exit();
//       }
//       exit();
//     }
//     else {
//       echo "not verified";
//     }
//   }
// } -->
