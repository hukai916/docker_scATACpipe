<html>
  <?php
  // Check if internal user and if result folder is mounted correctly, if not, dynamically mount it.
    require "includes/dbh.inc.php";
    $user_id = $_GET["user"];
    $study_name = $_GET["study"];
    $study_id   = $_GET["study_id"];
    $emailUser  = "";
    $studyFolderPath = "";
    $userInternal = 0;

    // Retrieve user email to see if they are internal or not:
    $sql = "SELECT emailUsers, uidUsers FROM users WHERE idUsers = ?";
    if (!($stmt = $conn->prepare($sql))) {
      echo "SQL error3!";
      exit();
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($emailUser, $uidUser);
    $stmt->fetch();
    $stmt->close();
    // Retrieve studyFolderPath:
    $sql = "SELECT studyFolderPath, hpccID FROM study WHERE uidStudy = ?";
    if (!($stmt = $conn->prepare($sql))) {
      echo "SQL error3!";
      exit();
    }
    $stmt->bind_param("i", $study_id);
    $stmt->execute();
    $stmt->bind_result($studyFolderPath, $hpccID); // Here the hpccID is what user used to login to his/her hpcc account
    $stmt->fetch();
    $stmt->close();

    // Check if internal from suffix of email address:
    function endsWith($string, $endString) {
      $len = strlen($endString);
      if ($len == 0) {
          return true; }
      return (substr($string, -$len) === $endString);
    }

    if (endsWith($emailUser, "@umassmed.edu")) {
      $userInternal = 1;
    }

    // Intentionally set Paul's account as external user.
    if (endsWith($emailUser, "paul.kaufman1@umassmed.edu")) {
      $userInternal = 0;
    }
    if (endsWith($emailUser, "michelle.kelliher@umassmed.edu")) {
      $userInternal = 0;
    }
    if (endsWith($emailUser, "jonathan.selway@umassmed.edu")) {
      $userInternal = 0;
    }
    if (endsWith($emailUser, "Kevin.OConnor@umassmed.edu")) {
      $userInternal = 0;
    }

    echo '<script> let mounted = "yes"; </script>';

    // Obsolete:
    // if ($userInternal) {
    //   // create user folder on web server if not exist:
    //   $userFolderWeb = "/var/www/html/OneStopRNAseqResUMMS/users/".$user_id;
    //   if (!is_dir($userFolderWeb)) {
    //     mkdir($userFolderWeb, 0777, true);
    //   }
    //   // mount user study folder is not mounted:
    //   $mountTarget = $studyFolderPath.'users/'.$user_id.'/'.$study_name;
    //   $mountDestination = $userFolderWeb."/".$study_name;
    //
    //   echo "target: ".$mountTarget."<br>";
    //   echo "dest: ".$mountDestination."<br>";
    //
    //   // $cmdMountCheck = "mountpoint ".$mountDestination;
    //   $cmdMountCheck = "bash test.sh";
    //   // $cmdMountCheck = "ls -lat /proc/self/mountinfo";
    //   // $cmdMountCheck = "mountpoint /var/www/html/OneStopRNAseqRes";
    //   $output = "default";
    //   // $output1 = shell_exec($cmdMountCheck);
    //   echo "before_cmd: ".$cmdMountCheck."<br>";
    //   echo "shell: ".shell_exec("echo $0")."<br>";
    //   echo "whoami: ".shell_exec("whoami")."<br>";
    //   echo "before_res: ".shell_exec($cmdMountCheck)."<br>";
    //   // exec("touch ".$mountDestination."/test.from2.txt");
    //
    //   if (endsWith($output1, " is a mountpoint\n")) {
    //     echo "test: ". $output."<br>";
    //     echo "mountCheck: ".$cmdMountCheck."<br>";
    //     // if mounted, do nothing
    //     echo "mounted<br>";
    //     echo '<script> mounted = "yes"; </script>';
    //   } else {
    //     echo "not mounted<br>";
    //     echo $output1."<br>";
    //     $cmdUnmount = "fusermount -u ".$mountDestination;
    //     // shell_exec($cmdUnmount);
    //     // shell_exec("touch ".$mountDestination."/from_web.txt");
    //     // exec("php php_unmount.php /var/www/html/OneStopRNAseqResUMMS/users/148/Example_study1_h0.19.24-12.07.2020");
    //
    //     echo "whoamI_before: ".exec('whoami')."<br>";
    //     // exec($cmdUnmount);
    //     // exec("rm -r ".$mountDestination);
    //     echo "whoamI_after: ".exec('whoami')."<br>";
    //     echo "test: ".$output."<br>";
    //     // unmount first to prepare for new mount
    //     echo '<script> mounted = "no"; </script>';
    //     $cmdUnmount = "fusermount -u ".$mountDestination;
    //     // $output = exec($cmdUnmount);
    //
    //     // remount by performing the exp job
    //     echo "private_key: ".$user_id."_".$hpccID."<br>";
    //     echo "target: ".$mountTarget."<br>";
    //     echo "dest: ".$mountDestination."<br>";
    //     echo "passPhrase: ".$user_id."_"."PASS_placehoder"."<br>";
    //     echo "accountID: ".$hpccID."<br>";
    //
    //     echo '<script> let userID = "'.$user_id.'";';
    //     echo '  let userHPCC = "'.$hpccID.'";';
    //     echo '  let mountTarget = "'.$mountTarget.'";';
    //     echo '  let mountDist = "'.$mountDestination.'";';
    //     echo '</script>';
    //
    //     // $cmdMount = "expect -f autoMount.ex p ".
    //     echo "Please enter your OSR account (".$uidUser.") password: ";
    //     echo '<input id="input_pw" type="password">';
    //     echo '<button id="btn_pw" type="button">Verify</button>';
    //   }
    // }
    if ($userInternal) {
      // Hide result page for now:
      echo '<script> mounted = "no"; </script>';
    }
   ?>


  <head>
    <div class="modal" style="display: none">
      <div class="modal-content">
        <p>Mounting results ...</p>
      </div>
    </div>

    <script>
      let btn_pw = document.querySelector("#btn_pw");
      let input_pw = document.querySelector("#input_pw").value;

      btn_pw.addEventListener("click", function(e) {
        console.log("clicked pw: " + input_pw);
        // console.log("here is variable:" + input_pw); // input_pw will not be captured, due to function scope?
        console.log(document.querySelector("#input_pw").value);
        document.querySelector(".modal").style.display = "block";

        let userInfo = { "userID": userID,
                         "userHPCC": userHPCC,
                         "mountTarget": mountTarget,
                         "mountDist": mountDist,
                         "userPW": document.querySelector("#input_pw").value
                       };

        $.ajax({
          // async: false, //// Switched to JS "onclick" event so that don't need to set it to false when dealing with form submission since there is no default submit callback event with the click event. Also, the e.preventDefault() is no longer needed. This way, we avoid setting async: false, which is deprecated due to its unfriendly user experience.
          url: "ViewResultsVerify.php",
          method: "POST",
          data: userInfo,
          dataType: "json", // To auto convert php returned json value
        }).done(function(res) {
          console.log("from ViewResultsVerity ajax done: ");
          console.log(res);
        }).fail(function() {
          console.log("from ViewResutlsVeriry ajax failed!");
        }).always(function(res) {
          console.log("from ViewResultsVerify ajax always: ");
          document.querySelector(".modal").style.display = "none";
        });



      })
    </script>
    <script src="/js/jquery-3.5.0.js"></script>
    <link rel="stylesheet" href="CSS/index_workflow.css">
    <link rel="stylesheet" href="CSS/view_result.css">
  </head>

  <body>
    <div class="wrapper-internal" style="display: none">
      <?php
        include("header.php");
        ?>

      <script>
        if (mounted === "no") {
          document.querySelector(".wrapper-internal").style.display = "block";
        }
      </script>

      <div class="wrapper-internal-style" style="display: none">
        <script>
          if (mounted === "no") {
            document.querySelector(".wrapper-internal-style").style.display = "block";
          }
        </script>

        <h2>To view results for this study, you have the following options:</h2>

        <div class="option option1">
          <h3>Option1: web display</h3>
          <p>(under development)</p>
        </div>

        <div class="option option2">
          <h3>Option2: view in your GHPCC space</h3>
          <p>Results for this study are stored at: <?php echo $studyFolderPath.$user_id."/".$study_name; ?></p>
          <p>You can use rsync command to download the results to your local machine.</p>
        </div>

        <div class="option option3">
          <h3>Option3: transfer results from your GHPCC to your dropbox</h3>

          <div class="option3-dropbox">
            <p id="p_osr" style="padding-left: 0rem">Enter your OneStopRNAseq account (<span id="span_hpccID"><?php echo $hpccID;?></span>) password to authenticate: <input type="password" id="osr_pw" value="">
            <button type="button" name="button">Submit</button>
            </p>
            <div class="option3_dropbox option3-dropbox-setup" style="display: none">
              <h3>Please first setup your Dropbox account according to the instructions below and then click "Submit" again</h3>
              <p>Step1: Download the Dropbox-Uploader API to your home dir with the following commands on GHPCC if it is not there yet.</p>
              <p class="command">Commands: cd ~/; git clone https://github.com/andreafabrizi/Dropbox-Uploader.git</p>
              <p>Step2: Setup your dropbox account to allow GHPCC to connect to it via the API with the following command.</p>
              <p class="command">Command: ~/Dropbox-Uploader/dropbox_uploader.sh</p>
              <p>You will see several prompt messages as shown below.</p>
              <p>1) Open the following URL in your Browser, and log in using your account: https://www.dropbox.com/developers/apps</p>
              <p>2) Click on "Create App", then select "Choose an API: Scoped Access"</p>
              <p>3) Choose the type of access you need: "App folder"</p>
              <p>4) Enter the "App Name" that you prefer (e.g. MyUploader185272809711935), must be unique</p>
              <p>Now, click on the "Create App" button.</p>
              <p>5) Now the new configuration is opened, switch to tab "permissions" and check "files.metadata.read/write" and "files.content.read/write"</p>
              <p>Now, click on the "Submit" button.</p>
              <p>6) Now to tab "settings" and provide the following information: (can be found at https://www.dropbox.com/developers/apps)</p>
            </div>

            <div class="option3_dropbox option3-dropbox-upload" style="display: none">
              <p style="color: red">Dropbox-Uploader API is ready!</p>

              <div class="option3-btn-upload">
                <button id="btn_upload" type="button" name="button">Upload</button>
                <textarea id="textarea_upload" name="name" rows="3" cols="80" style="resize: none; margin-top: 0.5rem; padding: 1rem; display: none"></textarea>
              </div>

              <div class="option3-btn-log">
                <button id="btn_log" type="button" name="button">View log</button>
                <br>
                <textarea id="textarea_view_log" name="name" rows="20" cols="80" style="resize: none; margin-top: 0.5rem; padding: 1rem; display: none"></textarea>
              </div>
            </div>

            <div class="option3_dropbox option3-dropbox-display" style="display: none">
              <p style="color: red">Failed to authenticate! Please contact administer.</p>
            </div>
          </div>

          <p></p>
          <script>
            // Check to see if dropbox-uploader API is ready or not:
            let btn_upload_dropbox = document.querySelector(".option3-dropbox button");
            let osr_pw = "";

            btn_upload_dropbox.addEventListener("click", function(e) {
            let option3Arr = [...document.querySelectorAll(".option3_dropbox")];
            option3Arr.forEach((item, i) => {
              item.style.display = "none";
            });

            // document.querySelector(".option3-dropbox-upload").style.display = "none";

            console.log("before dropbox ajax");

            document.querySelector(".modal div p").innerHTML = "Authenticating ... please be patient ...";
            document.querySelector(".modal").style.display = "block";

            osr_pw = document.querySelector("#osr_pw").value;
            let hpcc_id = document.querySelector("#span_hpccID").innerHTML;
            let study_folder = "<?php echo $studyFolderPath.$user_id."/".$study_name?>";

            if (osr_pw === "") {
              alert("OSR acount password can't be empty!");
              document.querySelector(".modal").style.display = "none";
              return;
            }

            console.log("OSR pw: " + osr_pw);
            console.log("GHPCC accont: " + hpcc_id);
            console.log("Study folder: " + study_folder);
            console.log("User id: " + <?php echo $user_id; ?>)

            let data_dropbox = {
              "osr_pw": osr_pw,
              "hpcc_id": hpcc_id,
              "study_folder": study_folder,
              "user_id": <?php echo $user_id; ?>
            }

            $.ajax({
              url: "includes/dropbox_uploader.inc.php",
              method: "POST",
              data: data_dropbox,
              dataType: "json", // To auto convert php returned json value
            }).done(function(res) {
              let hpcc_status = res["hpcc_login"],
                  dropbox_uploader = res["dropbox_uploader"],
                  hpcc_id = res["hpcc_id"],
                  osr_pw = res["osr_pw"],
                  dropbox_uploader_status = res["dropbox_uploader_status"]

              if (dropbox_uploader_status === "not ready") {
                document.querySelector(".option3-dropbox-setup").style.display = "block";
                document.querySelector(".option3-dropbox-upload").style.display = "none";
              } else if (dropbox_uploader_status === "ready") {
                document.querySelector(".option3-dropbox-setup").style.display = "none";
                document.querySelector(".option3-dropbox-upload").style.display = "block";
              }

              console.log("hpcc resArr: " + res);
              console.log("hpcc status: " + hpcc_status);
              console.log("dropbox_uploader: " + dropbox_uploader);
              console.log("dropbox_uploader_status: " + dropbox_uploader_status);
              console.log("hpccID: " + hpcc_id);
              console.log("osr_pw: " + osr_pw);
              console.log("test: " + res["test"]);
            })
            .fail(function() {
              document.querySelector(".option3-dropbox-display").style.display = "block";
            })
            .always(function() {
              document.querySelector(".modal").style.display = "none";
            });
            })


            // dropbox_uploader upload
            let btn_upload = document.querySelector("#btn_upload");
            btn_upload.addEventListener("click", function(e) {
              document.querySelector("#textarea_upload").style.display = "block";
              document.querySelector("#textarea_upload").innerHTML = "Communicating with GHPCC ... please be patient ...";
              // Add modula Here
              data_dropbox_upload = {
                "user_id": <?php echo $user_id; ?>,
                // "osr_pw": document.querySelector("#osr_pw").value,
                "osr_pw": osr_pw,
                "hpcc_id": document.querySelector("#span_hpccID").innerHTML,
                "study_folder": "<?php echo $studyFolderPath.$user_id."/".$study_name?>",
              }

              console.log("\nbefore upload ajax ...");
              $.ajax({
                url: "includes/dropbox_uploader_upload.inc.php",
                method: "POST",
                data: data_dropbox_upload,
                dataType: "json", // To auto convert php returned json value
              })
              .done(function(res) {
                console.log("Dropbox upload cmd: " + res["cmd"]);
                if ((res["hpcc_login"] === "success: dropbox uploader hpcc login") && (res["cmdExit"]) === 0) {
                  document.querySelector("#textarea_upload").innerHTML = 'Job submitted successfully, you can check the status by clicking on the "View log" button below.';
                } else if ((res["hpcc_login"] === "success: dropbox uploader hpcc login") && (res["cmdExit"]) === 999) {
                  document.querySelector("#textarea_upload").innerHTML = 'Job is still running, you can check the status by clicking on the "View log" button below.';
                } else {
                  document.querySelector("#textarea_upload").innerHTML = 'Job failed to submit, pls contact administer.';
                }
              })
              .fail(function(res) {
                console.log("fail cmd: " + res["cmd"]);
                document.querySelector("#textarea_upload").innerHTML = 'Job failed to submit, pls contact administer.';
                }
              )
              .always(function(res) {
                console.log("always: " + res);
                console.log("keyFile: " + res["keyFile"]);
                console.log("keyPass: " + res["keyPass"]);
                console.log("hpcc_login: " + res["hpcc_login"]);
                console.log("cmdExit: " + res["cmdExit"]);
                console.log("jobStatusCmd: " + res["jobStatusCmd"]);
                console.log("jobStatus: " + res["jobStatus"]);
              });
            })

            // dropbox_uploader View log
            let btn_view_log = document.querySelector("#btn_log");
            btn_view_log.addEventListener("click", function(e) {
              document.querySelector("#textarea_view_log").innerHTML = "Fetching log file ... please be patient ...";
              document.querySelector("#textarea_view_log").style.display = "block";
              // Add modula Here
              data_view_log = {
                "user_id": <?php echo $user_id; ?>,
                // "osr_pw": document.querySelector("#osr_pw").value,
                "osr_pw": osr_pw,
                "hpcc_id": document.querySelector("#span_hpccID").innerHTML,
                "study_folder": "<?php echo $studyFolderPath.$user_id."/".$study_name?>",
              }

              console.log("before view log ajax ...");
              $.ajax({
                url: "includes/dropbox_uploader_viewlog.inc.php",
                method: "POST",
                data: data_view_log,
                dataType: "json", // To auto convert php returned json value
              })
              .done(function(res) {
                if ((res["hpcc_login"] === "success: dropbox uploader hpcc login") && (res["cmdExit"]) === 0) {
                  document.querySelector("#textarea_view_log").style.display = "block";
                  document.querySelector("#textarea_view_log").innerHTML = "Below are logs from Dropbox-Uploader API:\n\n" + res["cmd_res"];
                } else {
                  document.querySelector("#textarea_view_log").style.display = "block";
                  document.querySelector("#textarea_view_log").innerHTML = "Failed to load log file!";
                }
              })
              .fail(function(res) {
                console.log("failed");
                document.querySelector("#textarea_view_log").style.display = "block";
                document.querySelector("#textarea_view_log").innerHTML = "Failed to load log file!";
                }
              )
              .always(function(res) {
                console.log("always: " + res);
                console.log("keyFile: " + res["keyFile"]);
                console.log("keyPass: " + res["keyPass"]);
                console.log("hpcc_login: " + res["hpcc_login"]);
                console.log("cmdExit: " + res["cmdExit"]);
              });
            })


          </script>

        </div>

        <div class="option option4">
          <h3>Option4: transfer results from your GHPCC to local storage with FileZilla</h3>
          <p>Step1: download and install FileZilla from <a href="https://sourceforge.net/projects/filezilla/" target="_blank">https://sourceforge.net/projects/filezilla/</a></p>
          <p>Step2: open FileZilla and fill in the top bar (red arrows).<br>Host: ghpcc06.umassrc.org Username: user1 Password: password1 Port: 22</p>
          <p>Step3: you can now drag and drop from GHPCC to local storage (blue arrows).</p>
          <img src="images/filezilla.png" alt="FileZilla_GUI" style="width: 60rem; display:block; margin:auto; margin-top:1rem; border: solid 2px">
        </div>
      </div>

      <?php
        include('footer.html');
        ?>
    </div>


    <div class="wrapper">
      <script>
        if (mounted  === "yes") {
          document.querySelector(".wrapper").style.display = "block";
        } else if (mounted === "no") {
          document.querySelector(".wrapper").style.display = "none";
        }
      </script>

      <?php
        include("header.php");
        require "includes/dbh.inc.php";

        // Variable preparation:
        $user_id = $_GET["user"];
        $study_name = $_GET["study"];
        $study_id   = $_GET["study_id"];
        $prefix = "https://mccb.umassmed.edu/OneStopRNAseqRes/users/".$user_id."/".$study_name."/analysis_1/";
        $deseq2 = $prefix."DESeq2/";
        $dexseq = $prefix."DEXSeq/";
        $dexseq_count = $prefix."DEXSeq_count/";
        $salmonte = $prefix."SalmonTE_output/";
        $gsea   = $prefix."gsea/";
        $rmats  = $prefix."rMATS.";
        $qc     = $prefix."bam_qc/";
        $multiqc = $prefix."fastqc/multiqc_report.html";
        $fastqc  = $prefix."fastqc/";
        $ase    = $prefix."GATK_ASEReadCounter/";
        $bigwig = $prefix."bigWig/";
        $stringtie = $prefix."stringtie/";
        $sorted = $prefix."sorted_reads/";
        $count_as = 0; // document the number of AS contrasts.
        //// Retrive number of contrasts for AS:
        // $sql = "SELECT uidAnalysis FROM selectedAnalysis WHERE uidStudy = ?";
        // echo "test";
        $sql = "SELECT selectedAnalysis.analysis FROM selectedAnalysis RIGHT JOIN contrast ON (contrast.uidAnalysis=selectedAnalysis.uidAnalysis) WHERE uidStudy = ? AND analysis IN ('analysis_3', 'analysis_4')";
        if (!($stmt = $conn->prepare($sql))) {
          echo "SQL error3!";
          exit();
        }
        $stmt->bind_param("i", $study_id);
        $stmt->execute();
        $stmt->bind_result($_uidAnalysis_tem);
        while($stmt->fetch()) { // fetch_all needs another driver module to function
          $_uidAnalysis[] = $_uidAnalysis_tem; }
        $stmt->close();
        foreach($_uidAnalysis as $k=>$v) {
          // echo $k." -> ".$v."<br>";
          if (($v == "analysis_3") || ($v == "analysis_4")) {
            $count_as += 1;
          }
        }

        // Check to see if each analysis_1 to analysis_6 is selected by user or not, and assign JS variable accordingly.
        $sql = "SELECT analysis, analysisStatus FROM selectedAnalysis WHERE uidStudy = ?";
        if (!($stmt = $conn->prepare($sql))) {
          echo "SQL error3!";
          exit();
        }
        $stmt->bind_param("i", $study_id);
        $stmt->execute();
        $stmt->bind_result($_analysisArr_tem, $_analysisStatus_tem);
        while($stmt->fetch()) { // fetch_all needs another driver module to function
          $_analysisArr[] = $_analysisArr_tem;
          $_analysisStatusArr[] = $_analysisStatus_tem;
        }
        $stmt->close();

        // Retrieve entryType info: either fastq or bam
        $sql = "SELECT entryType FROM study WHERE uidStudy = ?";
        if (!($stmt = $conn->prepare($sql))) {
          echo "SQL error3!";
          exit();
        }
        $stmt->bind_param("i", $study_id);
        $stmt->execute();
        $stmt->bind_result($_entryType);
        $stmt->fetch();
        $stmt->close();
        $_analysisAll = ["analysis_0", "analysis_1", "analysis_2", "analysis_3", "analysis_4", "analysis_5", "analysis_6", "analysis7"];
        echo '<script> var entryType = "'.$_entryType.'"; </script>';
        // foreach($_analysisAll as $k=>$v) {
        foreach(range(0, count($_analysisAll) - 1) as $i) {
          echo '  <script> var '.$_analysisAll[$i].' = "no"; </script>';
          echo '  <script> var '.$_analysisAll[$i].'_status = ""; </script>';
        }
        foreach(range(0, count($_analysisArr) - 1) as $i) {
          if (in_array($_analysisArr[$i], $_analysisAll)) {
            echo '<script> var '.$_analysisArr[$i].' = "yes"; </script>';
            echo '<script> var '.$_analysisArr[$i].'_status = "'.$_analysisStatusArr[$i].'"; </script>';
          }
        }
        if (isset($_GET["focus"])) {
          echo   '<script> var focus = "'.$_GET["focus"].'"; </script>';
        } else {
          echo   '<script> var focus = "no"; </script>';
        }

        ?>
      <!-- Organize output delivery page: -->
        <div class="main">
          <h1>Analysis results for the study: <?php echo $study_name; ?> </h1>
          <div class="item-container">

            <div class="item analysis_0" id="analysis_0">
              <h2>QC metrics</h2>
              <p>(some results may take longer to show up)</p>
              <ul>
                <li class="qc-fastq">
                  <a href="<?php echo $fastqc."/details"; ?>" target="_blank">
                    Raw reads QC by FastQC
                  </a>
                </li>

                <li class="qc-fastq">
                  <a href="<?php echo $multiqc; ?>" target="_blank">
                    Raw reads QC by MultiQC
                  </a>
                </li>

                <li>
                  <a href="<?php echo $qc."QoRTs_MultiPlot"; ?>" target="_blank">
                    Post-alignment QC by QoRTs
                  </a>
                </li>

                <li class="qc-fastq">
                  <a href="<?php echo $fastqc."fastqc.zip"; ?>">
                    Download all FastQC files
                  </a> and
                  <a href="<?php echo $qc."bam_qc.zip"; ?>">
                    Download all BamQC files
                  </a>
                </li>

                <!-- <li>
                  QC plots from Quality of RNA-seq Tool-Set (QoRTS): <a href="<?php echo $qc."QoRTs_MultiPlot/" ?>">
                    QoRTs_MultiPlot
                  </a>
                </li>

                <li>
                  Sequence statistics at each base (SAMStat): <a href="<?php echo $qc."samstat/" ?>">
                    SAMStat
                  </a>
                </li>

                <li>
                  SAMTools stats for BAM files (SAMTools): <a href="<?php echo $qc."stats/" ?>">
                    stats
                  </a>
                </li>

                <li>
                  SAMTools idxstats showing read coverage landscape (SAMTools): <a href="<?php echo $qc."idxstats/" ?>">
                    idxstats
                  </a>
                </li> -->
              </ul>
            </div>

            <div class="item analysis_0" id="analysis_02">
              <h2>Alignment Results</h2>
              <ul>
                <li>
                  <a href="<?php echo $bigwig; ?>">
                    CPM normalized bigWig files
                  </a>
                </li>

                <li>
                  <a href="<?php echo $sorted; ?>">
                    Sorted BAM files
                  </a>
                </li>
              </ul>
            </div>

            <div class="item analysis_1" id="analysis_1">
              <h2>Differential Gene Expression Analysis (DGE) Results from DESeq2</h2>
              <ul>
                <li>
                  <a href="<?php echo $deseq2."DESeq2.html"; ?>">
                    Summary
                  </a>
                </li>

                <li>
                  <a href="<?php echo $deseq2."DESeq2.zip"; ?>">
                    Download all output files including differentially expressed genes
                  </a>
                </li>
              </ul>
            </div>

            <div class="item analysis_6" id="analysis_6">
              <h2>Gene Set Enrichment Analysis Results from GSEA</h2>
                <ul>
                  <li>
                    <a href="<?php echo $gsea; ?>">
                      Browse the results
                    </a>
                  </li>

                  <!-- <li>
                    <a href="<?php echo $gsea."gsea.zip"; ?>">
                      Download all results
                    </a>
                  </li> -->
                </ul>
            </div>

            <div class="item analysis_4" id="analysis_4">
              <h2>Differential Exon Usage Analysis Results from DEXSeq</h2>
              <ul>
                <li>
                  <a href="<?php echo $dexseq_count; ?>">
                    Count files
                  </a>
                </li>

                <li>
                  <a href="<?php echo $dexseq; ?>">
                    View all output files including differentially expressed exons
                  </a>
                </li>
              </ul>
            </div>

            <div class="item analysis_3" id="analysis_3">
              <h2>Alternative Splicing Analysis Results from rMATS</h2>
              <?php
              // $count_as = 1;
              // echo "Number of as: ".$count_as."<br>";
              if ($count_as == 1) {
                echo '  <ul>';
                echo '    <li>';
                echo '      <a href="'.$rmats.'1/output/">';
                echo '        Differential alternative splicing events';
                echo '      </a>';
                echo '    </li>';

                echo '    <li>';
                echo '      <a href="'.$rmats.'1/rMATS.1.zip">';
                echo '        Download all results';
                echo '      </a>';
                echo '    </li>';
                echo '  </ul>';
              } else {
                echo '  <ul>';
                foreach(range(0, $count_as - 1) as $i) {
                $i = $i + 1;
                echo '    <li>';
                echo '      <a href="'.$rmats.$i.'/output/">';
                echo '        Differential alternative splicing events for comparison '.($i + 1);
                echo '      </a>';
                echo '    </li>';
                }
                foreach(range(0, $count_as - 1) as $i) {
                $i = $i + 1;
                echo '    <li>';
                echo '      <a href="'.$rmats.$i."/rMATS.".$i.'.zip">';
                echo '        Download all results for comparison '.($i + 1);
                echo '      </a>';
                echo '    </li>';
                }
                echo '  </ul>';
              }

               ?>
            </div>

            <div class="item analysis_2" id="analysis_2">
              <h2>Differential Transposon Element Expression Analysis Results from SalmonTE</h2>
              <ul>
                <li>
                  <p>
                    Results are included in DGE results. Please note that this analysis is only available for human and mouse with input FASTQ or BAM files.
                  </p>
                </li>
              </ul>
            </div>

            <div class="item analysis_5" id="analysis_5">
              <h2>Allele Specific Gene Expression Analysis Results</h2>
              <?php
              echo '  <ul>';
              // foreach(range(0, $count_as) as $i) {

              echo '    <li>';
              echo '      <a href="'.$ase.'">';
              echo '        Allele specific gene expression quantification';
              echo '      </a>';
              echo '    </li>';
              echo '    <li>';
              echo '      <a href="'.$ase.'/GATK_ASEReadCounter.zip'.'">';
              echo '        Download allele specific gene expression quantification';
              echo '      </a>';
              echo '    </li>';
              // }
              echo '  </ul>';
               ?>
            </div>

            <div class="item analysis_7" id="analysis_7">
              <h2>Assembly Result</h2>
              <ul>
                <li>
                  <a href="<?php echo $stringtie; ?>">
                    stringtie
                  </a>
                </li>

              </ul>
            </div>

          </div>
        </div>

        <?php
        include('footer.html');
       ?>

    </div>

     <!-- Hide analysis div if not selected by user: -->
     <script>
      const arrAll = ["analysis_0", "analysis_1", "analysis_2", "analysis_3", "analysis_4", "analysis_5", "analysis_6", "analysis_7"];
      for (item of arrAll) {
        let x = document.querySelector("#" + item);
        let tem = eval(item); // there is no variable variable in JS in PHP you can use $$variable.
        if (tem == "no") {
          x.style.display = "none";
        }
      }
     </script>

     <!-- Make links unclickable if analysis not done:  -->
     <script>
       for (item of arrAll) {
         // let x = document.querySelector("." + item);
         let x = [...document.querySelectorAll("." + item)];
         let y = x.reduce(function(res, elem) {
           return res.concat([...elem.querySelectorAll('a')]);
         }, []);


         // let y = [...x.querySelectorAll('a')];
         try {
           var tem = eval(item + "_status");
         } catch(err) {
           var tem = null;
         }

         // console.log(tem +  " -> " + item);
         if (!(tem == "100")) {
           y.forEach((element, i) => {
             element.name = element.href;
             element.removeAttribute("href");
             element.style.color = "grey";
           });
         }
       }
     </script>

     <!-- Add red border to highlight analysis result if focus is set -->
     <script>
      if (!(focus == "no")) {
        console.log(focus);
        focus.split(",").forEach(function(element) {
          if (!(element == "")) {
            let div = document.querySelector("#" + element);
            div.style.border = "solid 3px red";
            console.log(div);
            console.log(focus);
          }
        })
      }
     </script>

     <!-- Hide fastq specific QC for BAM entry -->
     <script>
      if (!(entryType == "fastq") || (entryType == "geo")) {
        let fastqQCdiv = [...document.querySelectorAll(".qc-fastq")];
        fastqQCdiv.forEach((element, i) => {
          element.style.display = "none";
        });
      }
     </script>

     <!-- Hide analysis div if not selected by user -->
     <script>
       let analysisArr_test = ["analysis_0", "analysis_1", "analysis_2", "analysis_3", "analysis_4", "analysis_5", "analysis_6"];
       analysisArr_test.forEach(function(elem) {
         if (eval(elem) == "no") {
           let div2hide = document.querySelector("#" + elem);
           console.log(elem);
           // div2hide.style.display = "none";
         }
       })
     </script>

  </body>
</html>
