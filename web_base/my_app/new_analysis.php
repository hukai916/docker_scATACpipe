<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();

if (isset($_POST['seqDetect'])) {
  $_SESSION["paired_end"] = $_POST['seqDetect'];
}
// echo "paried_edn: ".$_SESSION["paired_end"]."<br>";
// echo "post: ".$_POST["seqDetect"].
// exit();

// Add in sample info into SESSION variable:
if (!isset($_POST['sampleLabel']) and !isset($_SESSION['sampleLabel'])) {
  // if (isset($_SESSION['sampleLabel']))
  //   {
  //     unset($_SESSION['sampleLabel']);
  //   }
  header("Location: new_study.php?no_newstudy");
  exit();
}
// else {
else if (!isset($_SESSION["sampleLabel"]) or isset($_POST["create_new_button"])) {
  // echo "NO SESSION<br>";
  // foreach($_POST["groupLabel"] as $k=>$v) {
  //   echo $k." -> ".$v."<br>";
  // }
  // exit();
  $_SESSION["groupLabel"]   = array_map("trim", array_values($_POST["groupLabel"])); // Get rid of trailing and leading spaces
  $_SESSION["groupLabel"]   = preg_replace('/\s+/', '_', $_SESSION["groupLabel"]); // Replace space with underscore

  $_SESSION["sampleLabel"]  = array_map("trim", array_values($_POST["sampleLabel"]));
  $_SESSION["sampleLabel"]  = preg_replace('/\s+/', '_', $_SESSION["sampleLabel"]);

  $_SESSION["batchID"]      = array_values($_POST["batchID"]);

  if (($_SESSION["entrySource"] == "dropbox") || ($_SESSION["entrySource"] == "hpcc")) {
    if ($_SESSION["entry_type"] == "fastq") {
      $_SESSION["r1url"]      = array_map("trim", array_values($_POST["r1url"]));
      $_SESSION["r1md5"]      = array_map("trim", array_values($_POST["r1md5"]));
      if (isset($_POST["r2url"])) {
        $_SESSION["r2url"]    = array_map("trim", array_values($_POST["r2url"]));
        $_SESSION["r2md5"]    = array_map("trim", array_values($_POST["r2md5"]));
      }
    }
    else if ($_SESSION["entry_type"] == "bam") {
      $_SESSION["bamurl"]        = array_map("trim", array_values($_POST["bamurl"]));
      $_SESSION["bammd5"]        = array_map("trim", array_values($_POST["bammd5"]));
    }
  }
  else if ($_SESSION["entrySource"] == "geo") {
    $_SESSION["gsm"]        = array_map("trim", array_values($_POST["gsm"]));
    $_SESSION["srx"]        = array_map("trim", array_values($_POST["srx"]));
    $_SESSION["seq"]        = array_map("trim", array_values($_POST["seq"]));
  }

} else { // SESSOIN has been set meaning that this is triggerred by "go back".
    if (isset($_GET["goback"])) {
      echo '<script>';
      echo '  var goback = "yes";';
      echo '</script>';
    }
}

// Store $sampleNum info:
$sampleNum = array(); # for each unique groupLabel, store the number of samples of that group
function startsWith ($string, $startString) {
      $len = strlen($startString);
      return (substr($string, 0, $len) === $startString);
}

foreach(array_unique($_SESSION["groupLabel"]) as $k=>$v) {
  $tem = 0;
  foreach($_SESSION["groupLabel"] as $k2=>$v2) {
    if ($v2 == $v) {
      $tem += 1;
    }
  }
  $sampleNum[$v] = $tem;
}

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

// Add entrySource JS variable:
echo 'var entrySource = '.'"'.$_SESSION["entrySource"].'"; ';

echo '</script>';
 ?>

<html lang="en" dir="ltr">
  <?php include("header.php"); ?>
  <!-- header.php must be above other style sheet since we would like to overwrite the restyle sheet in it -->
  <head>
    <link rel="stylesheet" href="CSS/style_new_analysis.css">
  </head>

  <body>
    <div id="main-div">
      <div id="div_0">
        <!-- <form action="logout.inc.php" method="post">
          <button id="btn-logout" name="submit-logout">Logout</button>
        </form> -->
        <?php echo "<h1>New Study: " .$_SESSION["study_name"]."</h1>"; ?>
      </div>

      <div id="div_desc">
        <h2>Please set up the comparisons to be made and the corresponding analysis parameters.<br><br>In the results, logFC will be computed as log2(GROUP A/GROUP B).</h2>
        <!-- <h2>Please set up the comparisons between GROUPS A and B and the corresponding parameters for the following analyses.<br>Click <a href="new_sample.php?goback=yes">go back</a> to fix the errors first if needed.</h2> -->
      </div>

      <form id="form_analysis" action="new_sample_inc.php" method="post" autocomplete="on">
      <!-- <form id="form_analysis" action="new_sample_inc.php" method="post"> -->
        <?php
          // foreach($_SESSION["analysis_selected"] as $k=>$v) {
          //   echo $k." -> ".$v."<br>";
          // }
          // exit();
          if (in_array("analysis_1", $_SESSION["analysis_selected"])) {
            echo '<div id="div_analysis1">';
            echo '  <p class="p_param">Differential gene expression analysis using DESeq2</p>';
            echo '</div>';
          }
        ?>

        <script type="text/javascript">
          function addAnalysis1() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis1_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample group(s) for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastTargetGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (["dropbox", "hpcc"].includes(entrySource)) {
                // if (i == 1 || i == 2 || i == 3) {
                if (i == 1) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
                }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
                }
              }
              else if (entrySource == "geo") {
                if (i == 1) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
                } else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
                }
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastInputGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (["dropbox", "hpcc"].includes(entrySource)) {
                // if (i == 4 || i == 5 || i == 6) {
              if (i == 2) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
                }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
                }
              }
              else if (entrySource == "geo") {
                if (i == 2) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
                } else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
                }
              }
            }
            html += ' </div>';

            // Only show other parameters for the first contrast:
            if (first == 1) {
              html += ' <div class="otherParam">';
              html += ' <p>Max_FDR<br>(Maximum False Discovery Rate)</p>';
              html += '  <input name="analysis1fdrCutoff[]" required type="number" value="0.05" step="any">';
              html += ' <p>Min_LFC<br>(Minimum Log2 Fold Change)</p>';
              html += '  <input name="analysis1lfcCutoff[]" required type="number" value="0.585" step="any">';
              html += ' <h3 id="h3-below">Below are optional:</h3>';
              html += ' <p>cooksCutoff <a class="a-questions" href="cookscutoff.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="FALSE">False';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="TRUE" checked>True';
              html += ' <p>independentFiltering <a class="a-questions" href="independentfiltering.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="TRUE">True';
              html += ' </div>';
            }
            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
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

          function addAnalysis1_add() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis1_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample group(s) for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastTargetGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (["dropbox", "hpcc"].includes(entrySource)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
              else if (entrySource == "geo") {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastInputGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (["dropbox", "hpcc"].includes(entrySource)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
              else if (entrySource == "geo") {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }
            html += ' </div>';

            // Only show other parameters for the first contrast:
            if (first == 1) {
              html += ' <div class="otherParam">';
              html += ' <p>Max_FDR<br>(Maximum False Discovery Rate)</p>';
              html += '  <input name="analysis1fdrCutoff[]" required type="number" value="0.05" step="any">';
              html += ' <p>Min_LFC<br>(Minimum Log2 Fold Change)</p>';
              html += '  <input name="analysis1lfcCutoff[]" required type="number" value="0.585" step="any">';
              html += ' <h3 id="h3-below">Below are optional:</h3>';
              html += ' <p>cooksCutoff <a class="a-questions" href="cookscutoff.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="FALSE">False';
              html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="TRUE" checked>True';
              html += ' <p>independentFiltering <a class="a-questions" href="independentfiltering.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
              html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="TRUE">True';
              html += ' </div>';
            }
            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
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


          function addAnalysis1_2(inputs, targets, cooksCutoff, independentFiltering, fdrCutoff, lfcCutoff, first) {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis1_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample group(s) for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastTargetGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (targets.includes(groupTem)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
              } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              checkboxName = "analysis1ContrastInputGroup_" + count_radio2 + "[]";
              console.log(entrySource);
              if (inputs.includes(groupTem)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
              } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }
            html += ' </div>';

            // Only show other parameters for the first contrast:
            if (first == 1) {
              html += ' <div class="otherParam">';
              html += ' <p>Max_FDR<br>(Maximum False Discovery Rate)</p>';
              html += '  <input name="analysis1fdrCutoff[]" required type="number" value="' + fdrCutoff +   '" step="any">';
              html += ' <p>Min_LFC<br>(Minimum Log2 Fold Change)</p>';
              html += '  <input name="analysis1lfcCutoff[]" required type="number" value="' + lfcCutoff + '" step="any">';
              html += ' <h3 id="h3-below">Below are optional:</h3>';
              html += ' <p>cooksCutoff <a class="a-questions" href="cookscutoff.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';

              if (cooksCutoff == "FALSE") {
                html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
                html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="TRUE">True';
              } else if (cooksCutoff == "TRUE") {
                html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="FALSE">False';
                html += ' <input name="analysis1cooksCutoff[' + count_radio2 + ']" type="radio" value="TRUE" checked>True';
              }

              html += ' <p>independentFiltering <a class="a-questions" href="independentfiltering.html" target="_blank"><img style="width:1.2rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';

              if (independentFiltering == "FALSE") {
                html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="FALSE" checked>False';
                html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="TRUE">True';
              } else if (independentFiltering == "TRUE") {
                html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="FALSE">False';
                html += '  <input name="analysis1independentFiltering[' + count_radio2 + ']" type="radio" value="TRUE" checked>True';
              }
              html += ' </div>';
            }

            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
              html += '   <button type="button" class="btn_add">Add more</button>';
            }
            html += '   <br>'
            if (first == 0) {
              html += '   <button type="button" class="btn_delete">Delete</button>';
            }
            html += ' </div>';

            // html += ' <div class="div_btn_add">';
            // if (first == 1) {
            //   html += '   <button type="button" class="btn_add">Add more</button>';
            // }
            // html += '   <br>'
            // if (first == 0) {
            //   html += '   <button type="button" class="btn_delete">Delete</button>';
            // }
            // html += ' </div>';

            html += '  </section>';

            count_radio2 += 1;
            $("#div_analysis1").append(html);
          }

          var count_radio2 = 0;
          first = 1; // remove delete button from first contrast
          if (typeof goback === 'undefined') {
            addAnalysis1();
            console.log("no goback");
            first = 0;
          } else if (goback == "yes") {
            var analysis1InputArr = <?php echo json_encode($_SESSION["analysis1Input"]); ?>;
            var analysis1TargetArr = <?php echo json_encode($_SESSION["analysis1Target"]); ?>;
            var cooksCutoff = <?php echo json_encode($_SESSION["analysis1cooksCutoff"]); ?>;
            var independentFiltering = <?php echo json_encode($_SESSION["analysis1independentFiltering"]); ?>;
            var fdrCutoff = <?php echo json_encode($_SESSION["analysis1fdrCutoff"]); ?>;
            var lfcCutoff = <?php echo json_encode($_SESSION["analysis1lfcCutoff"]); ?>;
            first = 1;

            for (let i = 0; i < analysis1InputArr.length; i++) {
            // for (let i = 0; i < 3; i++) { // must use let here, otherwise the global i will be contanimated.
              console.log("How many entered contrasts: " + analysis1InputArr.length);
              inputs   = analysis1InputArr[i];
              targets  = analysis1TargetArr[i];
              addAnalysis1_2(inputs, targets, cooksCutoff, independentFiltering, fdrCutoff, lfcCutoff, first);
              if (i == 0) {
                first = 0;
              }
            }
          }

          $(document).on("click", ".btn_add", function() { addAnalysis1_add(); } );
          $(document).on("click", ".btn_delete", function() {
            $(this).closest("section").remove();
          });
        </script>

        <?php
          if (in_array("analysis_3", $_SESSION["analysis_selected"]) || in_array("analysis_4", $_SESSION["analysis_selected"])) {
            echo '<div id="div_analysis3">';
            echo '  <p class="p_param">Alternative splicing and exon usage analysis using rMATS and DEXSeq';
            echo '</div>';
          }
        ?>

        <?php
          // if (in_array("analysis_4", $_SESSION["analysis_selected"])) {
          //   echo '<div id="div_analysis4">';
          //   echo ' <p class="p_param">Parameters for scRNA preprocessing:</p>';
          //   echo '   <section class="div_analysis4_param">';
          //   // echo '      <form id="form_analysis" action="new_sample_inc.php" method="post">';
          //   echo '        Expected cell number: <input name="cellNum" type="number" value="10000">';
          //   // echo '        Expected param2: <input type="number">';
          //   // echo '      </form>';
          //   echo '  </section>';
          //   echo '</div>';
          // }

         ?>

        <script type="text/javascript"> // analysis3 is for AS parameters
          function addAnalysis3() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis3_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample groups for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastTargetGroup_" + count_radio2 + "[]";
              if (["dropbox", "hpcc"].includes(entrySource)) {
                // if (i == 1 || i == 2 || i == 3) {
                if (i == 1) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
                }
              } else if (entrySource == "geo") {
                if (i == 1) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
                }
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastInputGroup_" + count_radio2 + "[]";
              if (["dropbox", "hpcc"].includes(entrySource)) {
                // if (i == 4 || i == 5 || i == 6) {
                if (i == 2) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
                }
              } else if (entrySource == "geo") {
                if (i == 2) {
                  html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>'; }
                else {
                  html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
                }
              }
            }

            html += ' </div>';
            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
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

          function addAnalysis3_add() {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis3_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample groups for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastTargetGroup_" + count_radio2 + "[]";
              if (["dropbox", "hpcc"].includes(entrySource)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
              } else if (entrySource == "geo") {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastInputGroup_" + count_radio2 + "[]";
              if (["dropbox", "hpcc"].includes(entrySource)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
              } else if (entrySource == "geo") {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + ' (' + sampleTem + ' samples)' + '<br>';
              }
            }

            html += ' </div>';
            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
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

          function addAnalysis3_2(inputs, targets, cooksCutoff, independentFiltering, fdrCutoff, lfcCutoff, first) {
            var html = "";
            // variable names: groupLabel_   groupNum
            html += '<section class="div_analysis3_param">';
            html += ' <div class="selectGroup">';
            html += ' <p>Select sample groups for GROUP A:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastTargetGroup_" + count_radio2 + "[]";
              // if (entrySource == "dropbox") { // if "go back", no need to distinguish dropbox or geo.
              if (targets.includes(groupTem)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
              } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }
            html += ' </div>';

            html += ' <div class="selectGroup">';
            html += '<p>Select sample group(s) for GROUP B:</p>';
            for (i = 1; i <= groupNum; i++) {
              groupTem = eval("groupLabel_" + i);
              sampleTem = eval("sampleNum_" + i);
              checkboxName = "analysis3ContrastInputGroup_" + count_radio2 + "[]";
              if (inputs.includes(groupTem)) {
                html += ' <input type="checkbox" name=' + checkboxName + ' checked value=' + groupTem + '>' + groupTem + '<br>';
              } else {
                html += ' <input type="checkbox" name=' + checkboxName + ' value=' + groupTem + '>' + groupTem + '<br>';
              }
            }

            html += ' </div>';
            html += ' <div class="div_btn_add">';
            if (first == 1 && groupNum > 2) {
              html += '   <button type="button" class="btn_add_analysis3">Add more</button>';
            }
            html += '   <br>'
            if (first == 0 && groupNum > 2) {
              html += '   <button type="button" class="btn_delete_analysis3">Delete</button>';
            }
            html += ' </div>';
            html += '  </section>';

            count_radio2 += 1;
            $("#div_analysis3").append(html);
          }

          var count_radio2 = 0;
          first = 1; // remove delete button from first contrast

          if (typeof goback === 'undefined') {
            addAnalysis3();
            console.log(<?php echo "'".$_SESSION["entrySource"]."'"; ?>);
            console.log("no goback");
            first = 0;
          } else if (goback == "yes") {
            var analysis3InputArr = <?php echo json_encode($_SESSION["analysis3Input"]); ?>;
            var analysis3TargetArr = <?php echo json_encode($_SESSION["analysis3Target"]); ?>;

            first = 1;
            // for (var i = 0; i < analysis1InputArr.length; i++) {
            for (let i = 0; i < analysis3InputArr.length; i++) { // must use let here, otherwise the global i will be contanimated.
              console.log("How many entered contrasts for analyis3 (AS): " + analysis3InputArr.length);
              inputs   = analysis3InputArr[i];
              targets  = analysis3TargetArr[i];
              addAnalysis3_2(inputs, targets, cooksCutoff, independentFiltering, fdrCutoff, lfcCutoff, first);
              if (i == 0) {
                first = 0;
              }
            }
          }

          $(document).on("click", ".btn_add_analysis3", function() { addAnalysis3_add(); } );
          $(document).on("click", ".btn_delete_analysis3", function() {
            $(this).closest("section").remove();
          });
        </script>

        <section style="text-align: center; padding-bottom: 30px;">
          <div id="div_btn-goback" style="display: inline; margin: 15px;">
            <?php
              if (($_SESSION["entrySource"] == "dropbox") || ($_SESSION["entrySource"] == "hpcc")) {
                echo ' <button style="width: 120px; height: 40px; font-size: 18px;" type="button" id="btn_goback" name="btn_goback" onclick='."'".'location.href="new_sample.php?goback=yes";'."'".'>Go back</button>';
              } else if ($_SESSION["entrySource"] == "geo") {
                echo ' <button style="width: 120px; height: 40px; font-size: 18px;" type="button" id="btn_goback" name="btn_goback" onclick='."'".'location.href="new_sample_geo.php?goback=yes";'."'".'>Go back</button>';
              }
             ?>
          </div>

          <div id="div_btn-submit" style="display: inline;">
            <button style="width: 120px; height: 40px; font-size: 18px;" type="submit" id="btn_submit" name="btn_submit">Submit</button>
          </div>

        </section>

      </form>

    </div>

    <?php include("footer.html"); ?>
  </body>


  <!-- Validate user analysis parameters -->
  <script>
  $("#form_analysis").on("submit", function(event) {
  // event.preventDefault(); // Disable the default submit event, perform check on input data first before submit.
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
      console.log("TEST of validate_analysis.php");
      console.log(res);
      console.log(res == "");
      console.log("done");
      if (res == "") {
        alert("No error found, please click OK!");
      } else {
        alert("Please correct the ERRORs:" + res);
        e.preventDefault(); //// Must be here
        //form.submit(); //use naive js form submit to avoid the JQuery preventDefault. if using JQuery submit, it returns the same form handler and get prevented again.
        //document.getElementById("sample_form").submit(form_data);
      }
    },
    done: function() {
      e.preventDefault();
    }

  })

  });
  </script>

</html>
