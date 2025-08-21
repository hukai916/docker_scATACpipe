<?php
require "header.php";
session_start();
 ?>

<div id="main-div-signup">
 <div id="placeholder"></div>
 <!-- <img id="lock-img" src="images/lock.png"> -->
 <div id="findUserID-div">
   <h1 id="findUserID-h1">Reset Your Password</h1>
   <form class="" action="includes/findPassword.inc.php" method="post">
     <h2 id="findUserID-h2">Enter your User ID:</h2>
     <input class="login-input" type="text" name="uidUser" placeholder="User ID" required >

     <h2 id="findUserID-h2">Enter your email address:</h2>
     <input class="login-input" type="text" name="email" placeholder="Email address" required >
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
              if (isset($_SESSION["emailSent"])) {
                echo json_encode($_SESSION["emailSent"]);
                unset($_SESSION["emailSent"]);
              } else {
                echo "notSet";
              }
              ?>;
  if (res == "notFound") {
    let div = document.querySelector("#findUserIDRes");
    let x = document.createElement("P");
    let t = document.createTextNode("Record not found!");
    x.appendChild(t);
    div.appendChild(x);
  } else if (res == "null") {
    // htpasswdXX
  } else if (res == "notSet")
  {
  } else if (res == "sent") {
      let div = document.querySelector("#findUserIDRes");
      let x = document.createElement("P");
      x.setAttribute("id", "findUserRes-p");
      let t = document.createTextNode("A recovery email has been sent to you. Please follow the instruction in the mail to reset your password.");
      x.appendChild(t);
      div.appendChild(x);
  } else if (res == "notSent") {
      let div = document.querySelector("#findUserIDRes");
      let x = document.createElement("P");
      x.setAttribute("id", "findUserRes-p");
      let t = document.createTextNode("Password reset email NOT sent, please try again later.");
      x.appendChild(t);
      div.appendChild(x);
  }
</script>
