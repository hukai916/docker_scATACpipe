<?php
session_start();
if ($_GET["entry_type"] == "bam") {
  $_SESSION["entry_type"] = "bam";
} else if ($_GET["entry_type"] == "fastq") {
  $_SESSION["entry_type"] = "fastq";
} else if ($_GET["entry_type"] == "feature_count") {
  $_SESSION["entry_type"] = "feature_count";
} else if (!isset($_SESSION["entry_type"])) {
  $_SESSION["entry_type"] = "NA";
}

if ($_GET["analysis"] == "analysis_1") {
  $_SESSION["analysis_selected"] = array("analysis_1");
} else if ($_GET["analysis"] == "analysis_2") {
  $_SESSION["analysis_selected"] = array("analysis_2");
} else if ($_GET["analysis"] == "analysis_3") {
  $_SESSION["analysis_selected"] = array("analysis_3");
} else if ($_GET["analysis"] == "analysis_4") {
  $_SESSION["analysis_selected"] = array("analysis_4");
} else if (!(isset($_SESSION["analysis_selected"]))) {
  $_SESSION["analysis_selected"] = "NA";
}

// exit();
if ($_GET['login'] == "success" and $_GET["view_history"] == "yes") {
  header("Location: view_history.php");
}


// foreach($_SESSION as $k=>$v) {
//   echo $k." -> ".$v."<br>";
//
// }
//
// exit();


?>

<html>
  <head>
    <script src="js/jquery-3.5.0.js"></script>
    <link rel="stylesheet" href="CSS/style_index_login.css">
    <script>
      let toggleViewHistory = 1; // toggle to control VIEW HISTORY button; if not using toggle, click VIEW HISTORY for the secodn time will show 2 rows by default.
      let toggleViewStudy = 1;
      $(document).ready(function() {
          $('#btn-newStudy').click(function() {
            if (toggleViewStudy) {
              $('#newStudy').load('newStudyPage.php');
              toggleViewStudy  = 0;
            }
            else {
              $('#newStudy').load('empty.php')
              toggleViewStudy = 1;
            }
          })
          $('#btn-viewHistory').click(function() {
             if (toggleViewHistory) {
               $('#viewHistory').load('ViewHistoryPage.php');
               toggleViewHistory = 0;
             }
             else {
               $('#viewHistory').load('empty.php'); // placeholder to refresh VIEW HISTORY as empty
               toggleViewHistory = 1;
               //window.location.reload(false); // Reload the current page.
             }
           })
      });
    </script>
  </head>

  <body>
    <?php include("header.php"); ?>

    <div id="main-div">
      <?php
        if (isset($_SESSION['userId'])) {
          // echo '<form action="includes/logout.inc.php" method="post">
          //         <button id="btn-logout" name="submit-logout">Logout</button>
          //       </form>';
        }
        else if ($_SESSION['admin_login'] == 'yes') {
          unset($_SESSION['admin_login']); # otherwise, clicking Home will not show New User
          echo '<div class="placeholder"></div>';
          echo '<img id="lock-img" src="images/lock.png">
                <div id="admin_login-div">
                  <h2 id="login-h2">LOGIN</h2>
                    <form action="includes/login.inc.php" method="post">
                    <input class="login-input" type="text" name="uid" placeholder="User ID ...">
                    <input class="login-input" type="password" name="pwd" value="Password">
                    <br>
                    <button name="submit-login">SIGN IN</button>
                </div>';
        }
        else
        {
          echo '<div class="placeholder"></div>';
          echo '
                <img id="lock-img" src="images/lock.png">
                <div id="user_login-div">
                  <h2 id="login-h2">LOGIN</h2>
                  <form action="includes/login.inc.php" method="post">
                    <input class="login-input" type="text" name="uid" placeholder="User ID ...">
                    <input class="login-input" type="password" name="pwd" value="Password">';
          // echo "index_login: ".$_GET["view_history"];

          if ($_GET["view_history"] === "yes") {
            echo '  <input class="login-input" type="hidden" name="view_history" value="yes">';
          } else {
            echo '  <input class="login-input" type="hidden" name="view_history" value="no">';
          }
          echo '    <br>
                    <button id="btn-submit" name="submit-login">SIGN IN</button>
                  </form>
                  <div id="newuser-a">
                    <a id="newuser-a" href="signup.php">New User?
                    </a>
                    <a class="find-a" href="findUserID.php">Forget User ID?
                    </a>
                    <a class="find-a" href="findPassword.php">Forget password?
                    </a>
                  </div>
                </div>';
          // echo '<a id="new-user" href="signup.php">New User</a>';
        }
       ?>
    <?php
      if ($_SESSION['role'] == 'admin') {
        require "admin_page.php";
        exit();
      }

      if (isset($_SESSION['userId'])) {
        if ($_GET['error'] == 'not_active') {
          // echo '  <p class = "login-status">Your account is not active: '.$_SESSION['userUid'].'! Please contact admin!</p>';
          $loginStatus = 'Your account is not active: '.$_SESSION['userUid'].'! Please contact admin!';
          unset($_SESSION['userId']);
          // exit();
        }
        $loginStatus = "You are";
        echo '<p class="login-status" id="logged">You are logged in as <strong>'.$_SESSION['userUid'].'</strong>';

        // $loginStatus = 'You are logged in: <strong>'.$_SESSION['userUid'].'</strong>!</p>' ;

        if ($_GET['new_submitted']) {
          echo '  <br><br><span id="span-view"> Your job has been submitted successfully and you can view your job status by clicking the "View History" button above.</span></p>';
          // echo '  <span id="span-view"> Your job has your job status by clicking the "View History" button below.</span></p>';
        } else {
          echo "</p>";
        }
        ?>

        <!-- Use Ajax to update the new study and view history -->

        <!DOCTYPE html>
        <div class="wrapper">
          <div id="div_holder"></div>

          <div id="div_desc_newstudy">
            <h2>New Study</h2>
          </div>

          <div id="div_main">
            <div id="div_study">
              <?php
              function endsWith($string, $endString) {
                $len = strlen($endString);
                if ($len == 0) {
                    return true; }
                return (substr($string, -$len) === $endString); }

                $_SESSION["userInternal"] = 0;
                if (endsWith($_SESSION["email"], "@umassmed.edu")) {
                  $_SESSION["userInternal"] = 1;
                }

                // Intentionally set Paul's account as external user.
                if (endsWith($_SESSION["email"], "paul.kaufman1@umassmed.edu")) {
                  $_SESSION["userInternal"] = 0;
                }
                if (endsWith($_SESSION["email"], "michelle.kelliher@umassmed.edu")) {
                  $_SESSION["userInternal"] = 0;
                }
                if (endsWith($_SESSION["email"], "jonathan.selway@umassmed.edu")) {
                  $_SESSION["userInternal"] = 0;
                }

                if (($_SESSION["entry_type"] == "fastq")) {
                  if ((!$_SESSION["userInternal"])) {
                    echo '<div class="div_newfrom">';
                    echo '  <form action="new_study.php" method="post">';
                    echo '    <!-- use hidden input to add a POST variable entrySource -->';
                    echo '    <input type="hidden" name="entrySource" value="dropbox">';
                    echo '    <button class="btn-NewStudy" type="submit" name="create_new_button">Upload data from Dropbox</button>';
                    echo '  </form>';
                    echo '</div>';

                    echo '<div class="div_newfrom">';
                    echo '  <form action="new_study.php" method="post">';
                    echo '    <input type="hidden" name="entrySource" value="geo">';
                    echo '    <button class="btn-NewStudy" type="submit" name="create_new_button">Upload data from GEO</button>';
                    echo '  </form>';
                    echo '</div>';
                  }
                  if ($_SESSION["userInternal"]) {
                    echo '<div class="div_newfrom">';
                    echo '  <form action="new_study_hpcc.php" method="post">';
                    echo '    <button class="btn-NewStudy" id="btn-hpcc-toggle" type="button" name="create_new_button">Upload data from/to HPCC</button>';
                    echo '  </form>';
                    echo '</div>';
                  }
                } else if (($_SESSION["entry_type"] == "bam")) {
                  if (!$_SESSION["userInternal"]) {
                    echo '<div class="div_newfrom">';
                    echo '  <form action="new_study.php" method="post">';
                    echo '    <!-- use hidden input to add a POST variable entrySource -->';
                    echo '    <input type="hidden" name="entrySource" value="dropbox">';
                    echo '    <button class="btn-NewStudy" type="submit" name="create_new_button">Upload data from Dropbox</button>';
                    echo '  </form>';
                    echo '</div>';
                  }

                  if ($_SESSION["userInternal"]) {
                    echo '<div class="div_newfrom">';
                    echo '  <form action="new_study_encode.php" method="post">';
                    echo '    <button class="btn-NewStudy" id="btn-hpcc-toggle" type="button" name="create_new_button">Upload data from/to HPCC</button>';
                    echo '  </form>';
                    echo '</div>';
                  }
                }
               ?>

              <!-- <div class="div_newfrom">
                <form action="new_study.php" method="post">
                  <input type="hidden" name="entrySource" value="geo">
                  <button class="btn-NewStudy" type="submit" name="create_new_button">Upload data from GEO</button>
                </form>
              </div>

              <div class="div_newfrom">
                <form action="new_study_encode.php" method="post">
                  <button class="btn-NewStudy" type="submit" name="create_new_button">Upload data from ENCODE<br>(under development)</button>
                </form>
              </div> -->
            </div>

            <div class="modal">
              <div class="modal-content">
                <p>Communicating with GHPCC</p>
              </div>
            </div>

            <div id="div_hpcc">
              <!-- <div id="div_hpcc_toggle">
                <button type="button" name="button" id="btn-hpcc-toggle">MCCB internal user?</button>
              </div> -->

              <div id="div_hpcc_content" style="display: none;">
                <!-- <span>As internal user, you can choose which space to use.</span> -->
                <!-- <form id="form-hpcc" class="" action="includes/find_hpcc.inc.php" method="post"> -->
                <!-- Here I comment out the form, otherwise pressing enter when focusing on the input field will submit the form and the JS won't be triggerred. -->
                <h2>GHPCC account ID: <a href="https://www.umassrc.org/hpc/" target="_blank"><img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></h2>
                <input id="input-hpcc-id" name="hpcc-id" type="text" value="" placeholder="ghpcc id ..." required>
                <br>
                <!-- <h2>GHPCC passcode:</h2> -->
                <input id="input-hpcc-pw" name="hpcc-pw" type="hidden" value="legacy" placeholder="ghpcc passcode ..." required>
                <!-- <br> -->
                <button id="btn-connect" type="button" name="submit_findHpcc">Connect</button>
                <div id="connect-status"></div>
                <!-- </form> -->

                <div id="div_hpcc_res">
                  <div id="div_hpcc_pubKey" style="display: none;">
                    <p id="p1">This service makes use of your UMass Shared Cluster account to access your storage and submit jobs to process pipelines. </p>
                    <p id="p2">In order to enable this you will need to add the following lines to your $HOME/.ssh/authorized_keys (likely <span id="span-home"></span>) file on the Shared Cluster; also need to run <span style="color: red"><i>chmod 500 ~/.ssh/authorized_keys</i></span>:</p>
                    <textarea></textarea>
                    <p id="p3">Please note that by adding this to your authorized_keys file it will allow this service to connect to the cluster using your account, access and modify files, run commands, and submit processing jobs. By adding this string to your authorized_keys file you are accepting the risks associated with making this access available.
                    The public key string above includes parameters that restrict how the key can be used - please be sure to include the entire string when adding it to your authorized_keys file. </p>
                    <p id="p4">You may remove our access and prevent connections to your cluster account at any time by removing the above string from your $HOME/.ssh/authorized_keys file on the UMass Shared Cluster, or by commenting it out (placing a '#' symbol at the beginning of the line). Doing so will prevent this service from functioning.</p>
                  </div>

                  <div id="div_hpcc_group">
                    <p></p>
                    <div id="div_hpcc_group_box">
                    </div>
                  </div>
                </div>
              </div>


            </div>
          </div>
        </div>

    <?php
      }
      else {

        if ($_GET['error'] == 'notVerified') {
          // echo "<p class='login-status'>Please verify your email before login!</p>";
          $loginStatus = 'Please verify your email before login!';
          // exit();
        }
        else if ($_GET['verified'] == 'yes') {
          // echo "  <p class='login-status'> Verified, please login! </p>";
          $loginStatus = 'Verified, please login!';
          // exit();
        }
          // echo "<p class='login-status' id='login_please'>Please login!</p>";
        else {
              $loginStatus = 'Please login!';
          }
        }
    if (!(substr($loginStatus, 0, 7 ) === "You are")) {
      echo '<div id="div_loginStatus">';
      echo '  <p>'.$loginStatus.'</p>';
      echo '</div>';
    }
     ?>
    </div>

    <div id="placeholder">
    </div>
    <!-- This old fashioned server-side php code turns out to be good and easy for inserting html pages. -->
    <?php include('footer.html'); ?>

    <!-- Dynamically show the hpcc div -->
    <script>
      const toggleHpcc = function() {
        let x = document.querySelector("#div_hpcc_content");
        if (x.style.display === "none") {
          x.style.display = "block";
        } else {
          x.style.display = "none";
        }
      }
      const btn_hpcc = document.querySelector("#btn-hpcc-toggle");
      btn_hpcc.addEventListener("click", toggleHpcc);
    </script>

    <!-- Use Ajax to check if hpcc connection is okay or not -->
    <script>
      function auto_grow(element) {
        element.style.height = "5px";
        element.style.height = (element.scrollHeight)+"px";
      }

      $("#btn-connect").on("click", function(event) {
        // First get rid of previous msg:
        document.querySelector("#div_hpcc_res").style.display = "none";

        let hpccID = document.querySelector("#input-hpcc-id").value;
        if (hpccID === "") {
          document.querySelector("#connect-status").innerHTML = "";
          alert("GHPCC acount ID can't be empty!");
          return;
        }

        var e = event; //// Must be here, otherwise the scope of e won't reach callback of ajax.
        var form = this; // make the scope of this form global so that ajax can access.
        var form_data = $(this).serialize();
        // confirm('Click OK to validate your inputs, it may take a few seconds...');
        let data_test = { "hpcc-id": document.querySelector("#input-hpcc-id").value,
                          "hpcc-pw": document.querySelector("#input-hpcc-pw").value};
        localStorage.setItem("hpccID", document.querySelector("#input-hpcc-id").value);
        localStorage.setItem("hpccPW", document.querySelector("#input-hpcc-pw").value);
        console.log("localStorage ...");

        console.log("before ajax");
        let connectStatus = document.querySelector("#connect-status");
        connectStatus.style.display = "block";
        connectStatus.innerHTML = "connecting ...";
        document.querySelector(".modal").style.display = "block";

        $.ajax({
          // async: false, //// Switched to JS "onclick" event so that don't need to set it to false when dealing with form submission since there is no default submit callback event with the click event. Also, the e.preventDefault() is no longer needed. This way, we avoid setting async: false, which is deprecated due to its unfriendly user experience.
          url: "includes/find_hpcc.inc.php",
          method: "POST",
          data: data_test,
          dataType: "json", // To auto convert php returned json value
        }).done(function(res) {
          // e.preventDefault();
          // let tem = res.split("<--->");
          // let hpcc_status = tem[0];
          // let hpcc_group_res = tem[1];
          // let hpcc_user = tem[2];
          // let hpcc_pub_key = tem[3].split('/[ ]+/').join(' ');
          // hpcc_pub_key = tem[3];
          // alert(tem);
          let hpcc_status = res["hpcc_login"],
              hpcc_group_res = res["res_group"],
              hpcc_user = res["hpcc_id"],
              hpcc_pub_key = res["hpcc_pub_key"];

          console.log("hpcc resArr: " + res);
          console.log("hpcc status: " + hpcc_status);
          console.log("hpcc group: " + hpcc_group_res);
          console.log("hpcc pubKey: " + hpcc_pub_key);
          console.log("hpcc user: " + hpcc_user);

          let hpcc_div_res     = document.querySelector("#div_hpcc_res");
          let hpcc_div_connect = document.querySelector("#div_hpcc_connect");
          let hpcc_div_group   = document.querySelector("#div_hpcc_group");
          // let hpcc_div_pubKey  = document.querySelector("#div_hpcc_pubKey");
          // let hpcc_span_pubKeyStore = document.querySelector("#pubKeyStore");
          // let hpcc_span_publicKey = document.querySelector("#pubKey textarea");
          // let pubKeyDisclaimer = document.querySelector("#pubKeyDisclaimer p");
          let hpccPubKeyDiv = document.querySelector("#div_hpcc_pubKey");
          let hpccPubKeySpan = document.querySelector("#div_hpcc_pubKey span");
          let hpccPubKeyTextarea = document.querySelector('#div_hpcc_pubKey textarea');

          if (hpcc_status == "failed") {
            document.querySelector("#div_hpcc_res").style.display = "block";
            document.querySelector("#div_hpcc_group").style.display = "none";
            hpccPubKeyDiv.style.display = "block";
            connectStatus.innerHTML = "Please follow the instructions below and reconnect!!";

            // hpcc_span_pubKeyStore.innerHTML = '/home/' + hpcc_user + '/.ssh/authorized_keys';
            console.log("home dir: " + hpcc_user);
            hpccPubKeySpan.innerHTML = "/home/" + hpcc_user + "/.ssh/authorized_keys";
            hpccPubKeyTextarea.innerHTML = 'from="146.189.21.211",no-agent-forwarding,no-port-forwarding,no-X11-forwarding ' + hpcc_pub_key;
            // // below is to auto size the textarea
            hpccPubKeyTextarea.style.height = "5px";
            hpccPubKeyTextarea.style.height = (hpccPubKeyTextarea.scrollHeight)+"px";

          } else {
            document.querySelector("#div_hpcc_res").style.display = "block";
            hpccPubKeyDiv.style.display = "none";
            document.querySelector("#div_hpcc_group").style.display = "block";
            connectStatus.innerHTML = "Success!";

            if (hpcc_group_res.length == 0) {
              let p = document.querySelector("#div_hpcc_group p");
              p.innerHTML = "You don't have active space on ghpcc!";
              connectStatus.innerHTML = "You don't have active space on ghpcc!!";
            } else {
              let divbox = document.querySelector("#div_hpcc_group_box");

              let tem = "<form method='post'>";
              tem = tem + "<h2>Where to store your results:</h2>";
              tem = tem + "  <select id='select_hpcc'>";
              let temArr = hpcc_group_res.split(" ");
              // tem = tem + "    <option selected>default</option>";
              for (let i = 0; i < temArr.length; i++) {
                let hpccGroupArr = temArr[i].split("<->");
                let space = hpccGroupArr[0];
                let avail = hpccGroupArr[1];
                if (!(space === "")) {
                  space = space + "/OneStopRNAseq/"
                  tem = tem + '  <option value = "' + space + '" >' + space + ' (' + avail + ' left)</option>';
                }
                console.log("hpcc group -> " + i + " " + temArr[i]);
              }
              tem = tem + "</select>";

              tem = tem + "<h2>Where are your data:</h2>";
              // tem = tem + '<input type="hidden" name="entrySource" value="hpcc">';
              tem = tem + "<select id='select_hpcc_data' name='selectEntrySource'>";
              tem = tem + " <option value='hpcc' selected>on hpcc</option>";
              tem = tem + " <option value='dropbox'>from dropbox</option>";
              tem = tem + " <option value='geo'>from GEO</option>";
              tem = tem + "</select>";

              tem = tem + "</form>";
              tem = tem + '<div class="div_newfrom" id="div_btn_hpcc"><form id="formHpcc" action="new_study.php" method="post"><button class="" type="submit" name="create_new_button">Submit</button></form></div>';
              divbox.innerHTML = tem;

              let divFromHpcc = document.querySelector(".div_newfrom #formHpcc");
              // Add additional hidden input for this newfrom form:
              let studySpace = document.createElement("INPUT"); // use createElement to append.
              studySpace.setAttribute("type", "hidden");
              studySpace.setAttribute("name", "study_space");
              studySpace.setAttribute("class", "new_space");
              studySpace.setAttribute("value", "default");
              divFromHpcc.appendChild(studySpace);

              let hpccID = document.createElement("INPUT");
              hpccID.setAttribute("type", "hidden");
              hpccID.setAttribute("name", "hpcc_id");
              hpccID.setAttribute("class", "new_hpcc_id");
              hpccID.setAttribute("value", "default");
              divFromHpcc.appendChild(hpccID);
              let hpccPW = document.createElement("INPUT");
              hpccPW.setAttribute("type", "hidden");
              hpccPW.setAttribute("name", "hpcc_pw");
              hpccPW.setAttribute("class", "new_hpcc_pw");
              hpccPW.setAttribute("value", "default");
              divFromHpcc.appendChild(hpccPW);
              let hpccEntry = document.createElement("INPUT");
              hpccEntry.setAttribute("type", "hidden");
              hpccEntry.setAttribute("name", "entrySource");
              hpccEntry.setAttribute("class", "new_hpcc_data");
              hpccEntry.setAttribute("value", "hpcc"); // default set to hpcc
              divFromHpcc.appendChild(hpccEntry);

              // Below need protection:
              document.querySelector(".new_hpcc_id").value = document.querySelector("#input-hpcc-id").value;
              document.querySelector(".new_hpcc_pw").value = document.querySelector("#input-hpcc-pw").value;

              // set the default space, otherwise the "default" will be used
              let study_space = document.querySelector("#select_hpcc");
              let space_selected = "";
              let space_selected_arr = [...document.querySelectorAll("#select_hpcc option")];
              space_selected_arr.forEach(function(elem) {
                if (elem.selected === true) {
                  space_selected = elem.value;
                  console.log("hpcc space selected result data: " + space_selected);
                  document.querySelector(".div_newfrom form input.new_space").value = space_selected;
                };
              })
              // change the once changed
              study_space.addEventListener("change", function(e) {
                console.log("space changed");
                let space_selected_arr = [...document.querySelectorAll("#select_hpcc option")];
                let space_selected = "";
                space_selected_arr.forEach(function(elem) {
                  if (elem.selected === true) {
                    space_selected = elem.value;
                    console.log("hpcc space selected result data: " + space_selected);
                    document.querySelector(".div_newfrom form input.new_space").value = space_selected;
                  };
                })
              })
              //
              let entry_source = document.querySelector("#select_hpcc_data");
              entry_source.addEventListener("change", function(e) {
                console.log("data location changed");
                let entry_source_selected_arr = [...document.querySelectorAll("#select_hpcc_data option")];
                let entry_source = "";
                entry_source_selected_arr.forEach(function(elem) {
                  if (elem.selected === true) {
                    entry_source = elem.value;
                    console.log("hpcc space selected raw data: " + entry_source);
                    document.querySelector(".new_hpcc_data").value = entry_source;
                  }});
                })
            } // okay too
          } // for else
        })
        .fail(function(res) {
          console.log("ajax error occured");
          document.querySelector("#connect-status").innerHTML = "Failed to connect!";
          let hpcc_status = res["hpcc_login"],
              hpcc_group_res = res["res_group"],
              hpcc_user = res["hpcc_id"],
              hpcc_pub_key = res["hpcc_pub_key"];

          console.log("hpcc resArr: " + res);
          console.log("hpcc status: " + hpcc_status);
          console.log("hpcc group: " + hpcc_group_res);
          console.log("hpcc pubKey: " + hpcc_pub_key);
          console.log("hpcc user: " + hpcc_user);
        })
        .always(function() {
          console.log("ajax complete");
          document.querySelector(".modal").style.display = "none";
        }); // for ajax success
        console.log("here we go");
      });

      // Assign entrySource once the select_hpcc_data changes:

    </script>

  </body>
</html>
