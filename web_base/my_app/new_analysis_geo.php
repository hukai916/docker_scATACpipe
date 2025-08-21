<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();
// Add in sample info into SESSION variable:
if (!isset($_POST['sampleLabel'])) {
  header("Location: new_study.php?no_newstudy");
  exit();
}
else {
  $_SESSION["groupLabel"]   = array_map("trim", array_values($_POST["groupLabel"]));
  $_SESSION["sampleLabel"]  = array_map("trim", array_values($_POST["sampleLabel"]));
  $_SESSION["batchID"]      = array_values($_POST["batchID"]);
  $_SESSION["gsm"]          = array_map("trim", array_values($_POST["gsm"]));
  $_SESSION["srx"]          = array_map("trim", array_values($_POST["srx"]));

  // Store $sampleNum info:
  $sampleNum = array(); # for each unique groupLabel, store the number of samples of that group
  function startsWith ($string, $startString) {
        $len = strlen($startString);
        return (substr($string, 0, $len) === $startString);
  }
  // foreach($_SESSION["sampleLabel"] as $k=>$v) {
  //     echo $k." -> ".$v."<br>";
  // }
  foreach(array_unique($_SESSION["groupLabel"]) as $k=>$v) {
    $tem = 0;
    foreach($_SESSION["sampleLabel"] as $k2=>$v2) {
      if (startsWith($v2, $v)) {
        $tem += 1;
      }
    }
    $sampleNum[$v] = $tem;
  }

  // foreach($_POST as $k=>$v) {
  //   echo "POST ".$k." -> ".$v."<br>";
  // }
  // foreach($_SESSION as $k=>$v) {
  //   echo "POST SESSION ".$k." -> ".$v."<br>";
  // }
  // foreach($_SESSION["analysis_selected"] as $k=>$v) {
  //   echo $k." -> ".$v."<br>";
  // }
  // Below is to store session variables into js variable:



  echo '<script>';
  $i = 1;
  foreach(array_unique($_SESSION["groupLabel"]) as $k=>$v) {
    $groupLabel = "groupLabel_".($i);
    echo 'var '.$groupLabel.' = "'.$v.'"; ';
    $i = $i + 1;
  }
  echo 'var groupNum = '.($i - 1).'; ';

  $j = 1;
  foreach($sampleNum as $k=>$v) {
    $sampleNumber = "sampleNum_".($j);
    echo 'var '.$sampleNumber.' = "'.$v.'"; ';
    $j = $j + 1;
  }

  echo '</script>';

} ?>

<html lang="en" dir="ltr">
  <?php include("header.php"); ?>
  <!-- header.php must be above other style sheet since we would like to overwrite the restyle sheet in it -->
  <head>
    <link rel="stylesheet" href="CSS/style_new_analysis.css">
  </head>

  <body>
    <div id="main-div">
      <div id="div_0">
        <!-- <form action="includes/logout.inc.php" method="post">
          <button id="btn-logout" name="submit-logout">Logout</button>
        </form> -->
        <?php echo "<h1>New Study: " .$_SESSION["study_name"]."</h1>"; ?>
      </div>

      <div id="div_desc">
        <h2>Please enter parameters for selected analysis:</h2>
      </div>

      <form id="form_analysis" action="includes/new_sample_geo.inc.php" method="post">
        <?php
          // foreach($_SESSION as $k=>$v) {
          //   echo $k." -> ".$v."<br>";
          // }
          // exit();
          if (in_array("analysis_1", $_SESSION["analysis_selected"])) {
            echo '<div id="div_analysis1">';
            echo '  <p class="p_param">Parameters for DEG analysis:</p>';
            echo '</div>';
          }
        ?>

        <script type="text/javascript">
          function addAnalysis1() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis1_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select target group(s):</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastTargetGroup_" + count_radio2 + "[]";
              if (i == 1) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>'; } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>'; } }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select input group(s):</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastInputGroup_" + count_radio2 + "[]";
              if (i == 2) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>'; } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>'; } }
            html += ' </div>';

            // Only show other parameters for the first contrast:
            if (first == 1) {
              html += ' <div class="otherParam">';
              html += ' <p>cooksCutoff:</p>';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="TRUE">True';
              html += ' <p>independentFiltering:</p>';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="TRUE">True';
              html += ' <p>fdrCutoff</p>';
              html += '  <input name="analysis1fdrCutoff[]" required type="number" value="0.05">';
              html += ' <p>lfcCutoff</p>';
              html += '  <input name="analysis1lfcCutoff[]" required type="number" value="1">';
              html += ' </div>';
            }
            html += ' <div class="div_btn_add">';
            if (first == 1) {
              html += '   <button type="button" class="btn_add">Add more</button>';
            }
            html += '   <br>'
            if (first == 0) {
              html += '   <button type="button" class="btn_delete">Delete</button>';
            }
            html += ' </div>';

            html += '  </section>';

            count_radio2 += 1;
            $("#div_analysis1").append(html);
          }
          var count_radio2 = 0;
          first = 1; // remove delete button from first contrast
          addAnalysis1();
          first = 0;

          $(document).on("click", ".btn_add", function() { addAnalysis1(); } );
          $(document).on("click", ".btn_delete", function() {
            $(this).closest("section").remove();
          });
        </script>

        <?php
          if (in_array("analysis_1", $_SESSION["analysis_selected"])) {
            echo '<div id="div_analysis3">';
            echo '  <p class="p_param">Parameters for AS analysis: total sample number in target group must match with input group</p>';
            echo '</div>';
          }
        ?>

        <?php
          if (in_array("analysis_4", $_SESSION["analysis_selected"])) {
            echo '<div id="div_analysis4">';
            echo ' <p class="p_param">Parameters for scRNA preprocessing:</p>';
            echo '   <section class="div_analysis4_param">';
            // echo '      <form id="form_analysis" action="includes/new_sample.inc.php" method="post">';
            echo '        Expected cell number: <input name="cellNum" type="number" value="10000">';
            // echo '        Expected param2: <input type="number">';
            // echo '      </form>';
            echo '  </section>';
            echo '</div>';
          }

         ?>

        <script type="text/javascript">
          function addAnalysis3() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis3_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select target group(s):</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastTargetGroup_" + count_radio2 + "[]";
              if (i == 1) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; } }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select input group(s):</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis3ContrastInputGroup_" + count_radio2 + "[]";
              if (i == 2) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; } }
            html += ' </div>';
            html += ' <div class="div_btn_add">';
            if (first == 1) {
              html += '   <button type="button" class="btn_add_analysis3">Add more</button>';
            }
            html += '   <br>'
            if (first == 0) {
              html += '   <button type="button" class="btn_delete_analysis3">Delete</button>';
            }
            html += ' </div>';
            html += '  </section>';

            count_radio2 += 1;
            $("#div_analysis3").append(html);
          }
          var count_radio2 = 0;
          first = 1; // remove delete button from first contrast
          addAnalysis3();
          first = 0;

          $(document).on("click", ".btn_add_analysis3", function() { addAnalysis3(); } );
          $(document).on("click", ".btn_delete_analysis3", function() {
            $(this).closest("section").remove();
          });
        </script>

        <div id="div_btn-submit">
          <button type="submit" id="btn_submit" name="btn_submit">Submit</button>
        </div>

      </form>

    </div>

    <?php include("footer.html"); ?>
  </body>


  <!-- Validate user analysis parameters -->
  <script>
  $("#form_analysis").on("submit", function(event) {
  //event.preventDefault(); // Disable the default submit event, perform check on input data first before submit.
                            // We eventually would like to run the default submit after user solves all alerts. so comment it out.
  var e = event; //// Must be here, otherwise the scope of e won't reach callback of ajax.
  var form = this; // make the scope of this form global so that ajax can access.
  var form_data = $(this).serialize();
  // confirm('Click OK to validate your inputs, it may take a few seconds...');

  $.ajax({
    async: false, //// Must be here
    url: "validate_analysis.php",
    method: "POST",
    data: form_data,
    success: function(res) {
      if (res == "") {
        alert("No error found, please click OK!");
      } else {
        alert("Please correct the ERRORs:" + res);
        e.preventDefault(); //// Must be here
        //form.submit(); //use naive js form submit to avoid the JQuery preventDefault. if using JQuery submit, it returns the same form handler and get prevented again.
        //document.getElementById("sample_form").submit(form_data);
      }
    }})
  });
  </script>

</html>
