<?php
  session_start();
  if (!isset($_SESSION["userUid"])) {
    header("Location: index_login.php?entry_type=fastq&analysis=analysis_1&view_history=yes");
  }
 ?>
 <html>
   <head>
     <script src="js/jquery-3.6.3.js"></script>
     <link rel="stylesheet" href="CSS/style_index_login.css">
   </head>

   <body>
     <?php include("header.php"); ?>
     <div id="main-div">
      <!-- Insert login status here: -->
      <?php
        echo '<p class="login-status" id="logged">You are logged in as <strong>'.$_SESSION['userUid'].'</strong>';
      ?>

      <div class="wrapper">
        <div id="div_holder"></div>

        <div id="div_main">

          <div id="div_desc_viewhistory">
            <h2>View History</h2>
          </div>

          <div id="div_history">
            <div id="div_statusCode">
              <div id="div_statusText">
                <h3>Here are a list of possible analysis status codes.</h3>
                <!-- <p>0:&emsp;&emsp;User's input received.    -> 900: failed</p>
                <p>1:&emsp;&emsp;Data has been uploaded successfully.  -> 901: failed</p>
                <p>2:&emsp;&emsp;The configuration file has been created successfully.      -> 902: failed</p>
                <p>3:&emsp;&emsp;The Snakemake file is ready to be run.        -> 903: failed</p>
                <p>4xxx:&nbsp;&nbsp;The job is running, XXX represents the percentage of tasks that have been completed.</p>
                <p>5xxx:&nbsp;&nbsp;The job is done! XXX indicates the percentage of tasks that have been successfully completed.</p> -->

                <p>0:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;User's input was received successfully.</p>
                <p>1:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Data was uploaded successfully.</p>
                <p>2:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The configuration was created successfully.</p>
                <p>3:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The Snakemake file is ready to run.</p>
                <p>4xxx:&nbsp;&nbsp;The job is running, xxx represents the percentage of tasks that have been completed.</p>
                <p>5xxx:&nbsp;&nbsp;The job is done! xxx indicates the percentage of tasks that have been successfully completed.</p>
                <p>9xx:&nbsp;&nbsp;&nbsp;&nbsp;The job failed.</p>
                <p>&emsp;&emsp;900: User's input was not received successfully.</p>
                <p>&emsp;&emsp;901: Data was not uploaded successfully.</p>
                <p>&emsp;&emsp;911: Data MD5 check failed.</p>
                <p>&emsp;&emsp;902: The configuration was not created successfully.</p>
                <p>&emsp;&emsp;903: The Snakemake file is not ready to run.</p>
                <p>&emsp;&emsp;904: The Snakemake job time out.</p>
              </div>
            </div>

            <div id="btn-viewHistory-div">
              <!-- <button type="button" id="btn-viewHistory" name="view_history_button">VIEW HISTORY</button> -->
              <div id='viewHistory'>
              </div>
            </div>
          </div>

        </div>
      </div>


    </div>
   </body>

   <div id="placeholder">
   </div>
   <!-- This old fashioned server-side php code turns out to be good and easy for inserting html pages. -->
   <?php include('footer.html'); ?>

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

      $('#viewHistory').load('ViewHistoryPage.php');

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
</html>
