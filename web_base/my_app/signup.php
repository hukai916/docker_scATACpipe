<?php
require "header.php";
 ?>

<div id="main-div-signup">
 <div id="placeholder"></div>
 <!-- <img id="lock-img" src="images/lock.png"> -->
 <div id="user_signup-div">
   <h1 id="newuser-h2">NEW USER</h1>
   <form class="" action="includes/signup.inc.php" method="post">
     <input class="login-input" type="text" name="uid" placeholder="Username" required >
     <input class="login-input" type="text" name="email" placeholder="Email (UMMS users must use umassmed.edu)" required >
     <input class="login-input" type="password" name="pwd" placeholder="Password" required >
     <input class="login-input" type="password" name="pwd_repeat" placeholder="Repeat password" requried >
     <br>
     <button id= "btn_signup" type="submit" name="submit_signup">Signup</button>
   </form>
   <?php
   if ($_GET['signup'] == 'success') {
     // echo ' <p class="signupmsg-p">Success! Please verify your email.</p>';
     $loginStatus = "Success! Please verify your email.";
   }
   if ($_GET['error'] == 'usertaken') $loginStatus = 'Sorry! Username already taken!';
    // echo '<p class="signupmsg-p">Sorry! Username already taken!</p>';
   if ($_GET['error'] == 'password_not_match') $loginStatus = 'Please check! Passwords don\'t match!';
   // echo '<p class="signupmsg-p">Please check! Passwords don\'t match!</p>';
   if ($_GET['error'] == 'invalid_username') $loginStatus = 'Please check! Invalid username!';
   if ($_GET['error'] == 'email_not_edu') $loginStatus = 'Please check! Only edu/gov email address allowed!';
   // echo '<p class="signupmsg-p">Please check! Invalid username!</p>';
   if ($_GET['error'] == 'email_not_sent') $loginStatus = 'Please check! Email address not valid!';
   // echo '<p class="signupmsg-p">Please check! Email address not valid!</p>';
   #if ($_GET['error'] == 'email_not_sent')

   echo '<div id="div_loginStatus">';
   echo ' <p>'.$loginStatus.'</p>';
   echo '</div>';

    ?>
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
