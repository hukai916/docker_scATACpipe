<?php
session_start();
include "includes/dbh.inc.php";
echo '<link rel="stylesheet" href="CSS/style_viewHistory.css">';

$_rootdir = "https://mccb.umassmed.edu/OneStopRNAseqRes/users/";

function retrieveAnalysis($_studyID, $conn) {
  $sql = "SELECT analysis, analysisStatus, analysisResult FROM selectedAnalysis WHERE uidStudy = $_studyID";
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $stmt->bind_result($_analysis, $_analysisStatus, $_analysisResult);
  while($stmt->fetch()) {
    $analysis[] = $_analysis;
    $analysisStatus[] = $_analysisStatus;
    $analysisResult[] = $_analysisResult;
  }
  $stmt->close();
  return array ($analysis, $analysisStatus, $analysisResult);
}

if (isset($_POST["studyShow"])) {$limit = $_POST["studyShow"];}
else {$limit = 10;}

$sql = "SELECT uidStudy, studyName, studyStatus, start_time, end_time FROM study WHERE action_delete = 0 AND idUsers = ".$_SESSION["userId"]." ORDER BY uidStudy DESC"." LIMIT ".$limit;
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($_res_uidStudy, $_res_studyName, $_res_studyStatus, $_res_start_time, $_res_end_time);

while($stmt->fetch()) {
  $res_uidStudy[] = $_res_uidStudy;
  $res_studyName[] = $_res_studyName;
  $res_studyStatus[] = $_res_studyStatus;
  $res_start_time[] = $_res_start_time;
  $res_end_time[] = $_res_end_time;
}
$stmt->close();

if (empty($_res_uidStudy)) {
  echo "No History!";
  $conn->close();
  exit();
}

echo '<div class="div_historyTableWrapper">';
function convertDT(string $stringDT) {
  $arr  = str_replace(".", "-", $stringDT);
  $arr2 = explode("-", $arr);
  $res  = new DateTime($arr2[5]."-".$arr2[3]."-".$arr2[4]);
  return $res;
} // The function can't be put inside foreach, otherwise unknown error.

foreach(range(0, (count($res_uidStudy) - 1)) as $i) {
  echo '<div class="div-tableMain">';
  echo '<div class="div-studyTable">';
  // echo "  <h3>Study_".($i+1).":  ".$res_studyName[$i]."</h3>";
  echo "  <h3>Study:  ".$res_studyName[$i]."</h3>";
  echo '</div>';

  // Retrieve current time:
  $now = date("h.i.s-m.d.Y");
  $nowDT = convertDT($now);

  // Retrieve start time:
  if (is_null($res_start_time[$i])) {
    $_tem = explode(".", end(explode("-", $res_studyName[$i])));
    $timeStart = new DateTime($_tem[2]."-".$_tem[0]."-".$_tem[1]);
  } else {
    $timeStart = convertDT($res_start_time[$i]);
  }
  // Retrieve end time:
  if (is_null($res_end_time[$i])) {
    $_tem = explode(".", end(explode("-", $res_studyName[$i])));
    $timeEnd = $timeStart;
  } else {
    $timeEnd = convertDT($res_end_time[$i]);
  }
  // Retrieve Days passes:
  $_days = $nowDT->diff($timeStart);
  $_days = $_days->days;
  $_studyStatus = $res_start_time[$i];
  $_status = "";
  // Assign different study status code depending on the days passed:
  // 1. if finished (timeEnd != timeStart):
  // echo "<p>RUN: ".$timeStart."</p>";
  // echo "RUN: ".$timeEnd."\n";

  // if (!($timeEnd == $timeStart)) {
  if (!($res_start_time[$i] == $res_end_time[$i])) { // don't use $timeEnd == $timeStart, since the DT object comparision operation is not behaving as expected.
    // if ($_days > 5) {
    if ($_days > 15) { # temporily set to 15 for sake of user 452
      $_studyStatus = "expired";
      $_status = "expired";
    } else {
      $_studyStatus = "active";
      $_days = $nowDT->diff($timeEnd);
      $_days = intval($_days->format('%a'));

      if ($res_end_time[$i] == NULL) {
        $_status = "pending";
      } else if ($res_studyStatus[$i] == 5100 || $res_studyStatus[$i] == 4100) {
        $_status = "completed, results will be deleted in ".(5 - $_days)." days";
      } else {
        // $_href = $_rootdir.$_SESSION["userId"]."/".$res_studyName[$i]."/analysis_1/job_status.log.txt";
        // $_status = '<a style="color: red;" href='.$_href.' target="_blank">partially failed, click the log file for details</a>';

        $_href1 = $_rootdir.$_SESSION["userId"]."/".$res_studyName[$i]."/analysis_1/job_status.log.txt";
        $_href2 = $_rootdir.$_SESSION["userId"]."/".$res_studyName[$i]."/analysis_1/log.snakemake.txt";
        $_status = '<span>partially failed, <a style="color: red;" href='.$_href1.' target="_blank">analysis_log</a>, <a style="color: red;" href='.$_href2.' target="_blank">full_snakemake_log</a></span>';
      }
    }
  } else {
    // if ($_days > 10) {
    if ($_days > 21) {
      $_studyStatus = "timeout";
      $_href1 = $_rootdir.$_SESSION["userId"]."/".$res_studyName[$i]."/analysis_1/job_status.log.txt";
      $_href2 = $_rootdir.$_SESSION["userId"]."/".$res_studyName[$i]."/analysis_1/log.snakemake.txt";
      $_status = '<span>partially failed, <a style="color: red;" href='.$_href1.' target="_blank">analysis_log</a>, <a style="color: red;" href='.$_href2.' target="_blank">full_snakemake_log</a></span>';
    } else {
      $_studyStatus = "running";
      $_status = "running";
    }
  }
//Insert retrieve analysis code here
  list ($res_analysisName, $res_analysisStatus, $res_analysisResult) = retrieveAnalysis($res_uidStudy[$i], $conn);
  echo '<table class="tableHistory">';
  echo '  <thead>
            <tr>
              <th class="th_name" scope="col">Analysis name</th>
              <th class="th_status" scope="col">Analysis status</th>
              <th class="th_result" scope="col">Analysis result</th>
              <th class="th_action" scope="col">Action</th>
            </tr>
          </thead>
          <tbody>';

  // foreach(range(0, count(array_unique($res_analysisName)) - 2) as $j) { ## Note that now we have 2 analysis (one for AS), hardcoded it to 1 by minus 2
  //   if ($res_analysisName[$j] == "analysis_1") {
      echo '  <tr>';
      echo '    <td>Comprehensive RNAseq pipeline</td>';
      // echo '    <td>'.$res_analysisStatus[$j].'</td>';
      echo '    <td>'.$res_studyStatus[$i].'</td>';
      if (!(($_studyStatus == "expire") || ($_studyStatus == "timeout"))) {
        echo '    <td><a href="ViewResults.php?user='.$_SESSION["userId"].'&study='.$res_studyName[$i].'&study_id='.$res_uidStudy[$i].'" target="_blank">View all results</a><br><span>(Study status: <span style="color: red; font-weight: 700;">'.$_status.'</span>)</span></td>';
      } else {
        echo '    <td><a name="ViewResults.php?user='.$_SESSION["userId"].'&study='.$res_studyName[$i].'&study_id='.$res_uidStudy[$i].'" target="_blank">View all results</a><br><span>(Study status: <span style="color: red; font-weight: 700;">'.$_status.'</span>)</span></td>';
      }

      echo '    <td><button class="btn-delete" data-attribute-studyname="'.$res_studyName[$i].'" data-attribute-studyid="'.$res_uidStudy[$i].'" data-attribute-userid="'.$_SESSION["userId"].'">Delete</button></td>';
      echo '  </tr>';
  //   }
  // }

  // Add analysis specific status code:
  foreach(range(0, count(array_unique($res_analysisName)) - 1) as $j) {
      echo '  <tr>';
      $res_analysisRuleName     = "";
      $res_analysisStatusText   = "";
      if ($res_analysisStatus[$j] == 100) {
        $res_analysisStatusText = "Done";
      } else if ($res_analysisStatus[$j] > 1) {
        $res_analysisStatusText = "Running: ".$res_analysisStatus[$j]."%";
      } else {
        $res_analysisStatusText = "Pending";
      }

      if ($res_analysisName[$j] == "analysis_0") {
        $res_analysisRuleName = "bam_qc";
        $res_analysisDisplayName = "QC";
        $focus = "analysis_0";
      } else if ($res_analysisName[$j] == "analysis_1") {
        $res_analysisRuleName = "DESeq2";
        $res_analysisDisplayName = "DGE";
        $focus = "analysis_1";
      } else if ($res_analysisName[$j] == "analysis_2") {
        $res_analysisRuleName = "SalmonTE";
        $res_analysisDisplayName = "DTE";
        $focus = "analysis_2";
      } else if ($res_analysisName[$j] == "analysis_3") {
        $res_analysisRuleName = "rMATS";
        $res_analysisDisplayName = "DAS";
        $focus = "analysis_3";
      } else if ($res_analysisName[$j] == "analysis_4") {
        $res_analysisRuleName = "DEXSeq";
        $res_analysisDisplayName = "DEU";
        $focus = "analysis_4";
      } else if ($res_analysisName[$j] == "analysis_5") {
        $res_analysisRuleName = "GATK_ASEReadCounter";
        $res_analysisDisplayName = "ASE";
        $focus = "analysis_5";
      } else if ($res_analysisName[$j] == "analysis_6") {
        $res_analysisRuleName = "GSEA_compression";
        $res_analysisDisplayName = "GSEA";
        $focus = "analysis_6";
      } else if ($res_analysisName[$j] == "analysis_7") {
        $res_analysisRuleName = "stringtie_merge";
        $res_analysisDisplayName = "ASSEMBLY";
        $focus = "analysis_7";
      }

      echo '    <td>'.$res_analysisDisplayName.'</td>';
      echo '    <td>'.$res_analysisStatusText.'</td>';
      // echo '    <td>'.$res_studyStatus[$i].'</td>';
      // echo '    <td><a href="ViewResults.php?user='.$_SESSION["userId"].'&study='.$res_studyName[$i].'&study_id='.$res_uidStudy[$i].'" target="_blank">Please click here to view the analysis results.'.$res_analysisResult[$i].'</a></td>';
      // echo '    <td><button class="btn-delete" data-attribute-studyname="'.$res_studyName[$i].'" data-attribute-studyid="'.$res_uidStudy[$i].'" data-attribute-userid="'.$_SESSION["userId"].'">Delete</button></td>';
      // echo '  </tr>';

      // echo '    <td>N/A</td>';
      // echo '    <td>N/A</td>';

      if (!(($_studyStatus == "expire") || ($_studyStatus == "timeout"))) {
        echo '    <td><a href="ViewResults.php?user='.$_SESSION["userId"].'&study='.$res_studyName[$i].'&focus='.$focus.'&study_id='.$res_uidStudy[$i].'#'.$focus.'" target="_blank">View results</a></td>';
      } else {
        echo '    <td><a name="ViewResults.php?user='.$_SESSION["userId"].'&study='.$res_studyName[$i].'&focus='.$focus.'&study_id='.$res_uidStudy[$i].'#'.$focus.'" target="_blank">View results</a></td>';
      }

      echo '    <td>N/A</td>';
      echo '  </tr>';
  }


    echo '  </tbody>';
    echo '</table>';
    echo '</div>';
}
$conn->close();
    echo '<div id="div_btn_showmore">';
    echo '  <button type="button" id="btn-showMore">SHOW MORE</button>';
    echo '</div>';
echo '</div>';
 ?>
<html lang="en" dir="ltr">
  <script>var studyShow = <?php
  if(isset($_POST["studyShow"])) {
    echo $_POST["studyShow"];}
  else {echo $limit;} ?>;
  </script>
  <script>
    $(document).ready(function () {
      $("#btn-showMore").click(function() {
        $("#viewHistory").load("ViewHistoryPage.php", {
          studyShow: studyShow + 2 })
      });
    });
  </script>


  <!-- Delete study by changing the action_delete to in the db -->
  <script>
    $(document).ready(function() {
      $(".btn-delete").click(function() {
        let studyid = $(this).attr("data-attribute-studyid"),
            userid  = $(this).attr("data-attribute-userid"),
            studyname = $(this).attr("data-attribute-studyname");

        confirm_msg = "Warning: Study " + studyname + " will be deleted!";
        alert_msg1  = "Notice: Study " + studyname + " has been removed from db!";
        alert_msg0  = "Warning: failed to delete, pls try again!";

        let userdata = {"study_id": studyid, "user_id": userid};
          if (confirm(confirm_msg)) {
            $.ajax({
              type: "POST",
              url: "includes/action_delete.php",
              data: userdata,
              success: function(data) {
                alert(alert_msg1);
                $("#viewHistory").load("ViewHistoryPage.php");
              },
              error: function(error) {
                alert(alert_msg0);
              }
            })
          }
      })
    })
  </script>
</html>
