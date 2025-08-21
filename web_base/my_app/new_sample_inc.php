<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// foreach($_SESSION as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
// exit();

// foreach($_SESSION["analysis_selected"] as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
// exit();

if (!isset($_POST['btn_submit'])) {
  header('Location: new_sample.php?error=no_newsample');
  exit();
 }
else {
  include("header.php");
  echo '<link rel="stylesheet" href="CSS/style_newSample_inc.css">';

  $analysis1ContrastTarget = array();
  $analysis1ContrastInput  = array();
  $analysis3ContrastInput  = array();
  $analysis3ContrastTarget = array();

  foreach($_POST as $k=>$v) {
    if (strpos($k, "analysis1ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
      array_push($analysis1ContrastTarget, $v);
    }
    if (strpos($k, "analysis1ContrastInputGroup_") !== false) {
      array_push($analysis1ContrastInput, $v);
    }
  }

  foreach($_POST as $k=>$v) {
    if (strpos($k, "analysis3ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
      array_push($analysis3ContrastTarget, $v);
    }
    if (strpos($k, "analysis3ContrastInputGroup_") !== false) {
      array_push($analysis3ContrastInput, $v);
    }
  }

  // Do the same for analysis-specific parameters:
  foreach($_SESSION["analysis_selected"] as $k=>$v) {
    if ($v == "analysis_1") {
      $_SESSION["analysis1Target"]  =  $analysis1ContrastTarget;
      $_SESSION["analysis1Input"]   =   $analysis1ContrastInput;
      $_SESSION["analysis1cooksCutoff"] = array_values($_POST["analysis1cooksCutoff"]);
      $_SESSION["analysis1independentFiltering"] = array_values($_POST["analysis1independentFiltering"]);
      $_SESSION["analysis1fdrCutoff"] = array_values($_POST["analysis1fdrCutoff"]);
      $_SESSION["analysis1lfcCutoff"] = array_values($_POST["analysis1lfcCutoff"]);
    }
    if ($v == "analysis_2") {
    }

    if ($v == "analysis_1") {
      $_SESSION["analysis3Target"]  =  $analysis3ContrastTarget;
      $_SESSION["analysis3Input"]   =   $analysis3ContrastInput;
    }

    // if ($v == "analysis_4") {
    //   $_SESSION["analysis4cellNum"] = $_POST["cellNum"];
    // }
  }

  echo '<div id="main-div">';
  echo '  <div id="div_0">';
  // echo '    <form action="includes/logout.inc.php" method="post">';
  // echo '      <button id="btn-logout" name="submit-logout">Logout</button>';
  // echo '    </form>';
  echo '      <h1>New Study: '.$_SESSION["study_name"].'</h1>';
  echo '  </div>';

  echo '  <div id="desc">';
  // if (in_array("analysis_4", $_SESSION["analysis_selected"])) {
  //   echo '    <h2>Please review your input below: if wrong, <a href="new_sample_analysis4.php" /a>go back</a>.</h2>';
  // } else {
  if (1) {
    // echo '    <h2>Please review your input and parameter settings carefully.<br>Click <a href="new_sample.php" /a>go back</a> to fix the errors first if needed<br>Click the submit button to start the analysis.</h2>';
    echo '    <h2>Please review your input and parameter settings carefully.<br><br>Click the submit button to start the analysis.</h2>';
  }
  echo '  </div>';
  echo '  <div id="div_data_meta">';
  echo '    <h3>A summary of the metadata</h3>';
  echo '    <p>Study name: <strong>'.$_SESSION['study_name'].'</strong></p>';
  echo '    <p>Reference genome: <strong>'.$_SESSION['user_genome'].'</strong></p>';
  if ($_SESSION["paired_end"] == "pair") {
    $seqType = "paired end";
  } else if ($_SESSION["paired_end"] == "single") {
    $seqType = "single end";
  }
  echo '    <p>Sequencing type: <strong>'.$seqType.'</strong></p>';

  if ($_SESSION["strandness"] == 0) {
    $strand = "unstranded";
  } else if ($_SESSION["strandness"] == 1) {
    $strand = "positive strand";
  } else if ($_SESSION["strandness"] == 2) {
    $strand = "negative strand";
  } else if ($_SESSION["strandness"] == 9) {
    $strand = "auto detection";
  }

  echo '    <p>Strandness: <strong>'.$strand.'</strong></p>';
  echo '    <p>Analysis: <strong>';

  $_temAnalysis = '';
  foreach($_SESSION["analysis_selected"] as $k=>$v) {
    if ("analysis_1" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Differential Gene Expression Analysis (DGE)</div>';
    }
    if ("analysis_2" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Differential Transposable Element Analysis (DTE)</div>';
    }
    if ("analysis_3" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Differential Alternative Splicing Analysis (DAS)</div>';
    }
    if ("analysis_4" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Differential Exon Usage Analysis (DEU)</div>';
    }
    if ("analysis_5" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Allele Specific Expression Quantification (ASE)</div>';
    }
    if ("analysis_6" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Gene Set Enrichment Analysis (GSEA)</div>';
    }
    if ("analysis_7" == $v) {
      $_temAnalysis = $_temAnalysis.'<br><div class="div-analysis-display">Assembly Analysis (Assembly)</div>';
    }
  }
  echo $_temAnalysis;

  // foreach($_SESSION['analysis_selected'] as $value) {
  //   if ($value == "analysis_1") {
  //     echo '"Comprehensive OneStopRNAseq pipeline"'.'  ';
  //   } else if ($value == "analysis_4") {
  //     echo '"scRNAseq preprocessing with cellranger"'.'  ';
  //   } else { echo $value."  "; }
  // }

  echo "</strong>";
  echo '    <p>Number of groups entered: <strong>'.count(array_unique($_SESSION["groupLabel"])).'</strong></p>';
  echo '    <p>Number of input samples: <strong>'.count($_SESSION["sampleLabel"]).'</strong></p>';
  if ($_SESSION["mode"] == "strict") {
    echo '<p>Only uniquely mapped reads will be used for gene quantification.</p>';
  } else if ($_SESSION["mode"] == "liberal") {
    echo '<p>All mapped reads including non-uniquely mapped will be used for gene quantification.</p>';
  }
  // echo '    <p>Selected MODE: <strong>'.$_SESSION["mode"].'</strong></p>';
  // echo '    <p>Selected NPLOTS value: <strong>'.$_SESSION['nplots'].'</strong></p>';
  echo '<p>Top '.$_SESSION['nplots'].' gene sets will be plotted from GSEA.</p>';
  if (strlen($_SESSION["analysis_vcf"]) > 15) {
    echo '    <p>Selected VCF file: <strong>'.substr(explode("/", $_SESSION["analysis_vcf"])[7], 0, -21).'</strong></p>';
  } else {
    echo '    <p>Selected VCF file: <strong>'.$_SESSION["analysis_vcf"].'</strong></p>';
  }

  echo '<p>Selected GSEA db file:</p>';
  if ($_SESSION["analysis_gsea_default"] == "yes") {
    echo '<div class="div-analysis-display">Default GSEA db: <strong>yes</strong></div>';
  } else {
    echo '<div class="div-analysis-display">Default GSEA db: <strong>no</strong></div>';
  }
  echo '<br>';
  if (strlen($_SESSION["analysis_gsea_upload"]) > 15) {
    echo '<div class="div-analysis-display">Upload GSEA db: <strong>'.substr(explode("/", $_SESSION["analysis_gsea_upload"])[7], 0, -21).'</strong></div>';
  } else {
    echo '<div class="div-analysis-display">Upload GSEA db: <strong>'.$_SESSION["analysis_gsea_upload"].'</strong></div>';
  }
  echo "<br>";
  if ($_SESSION["studySpace"] === "default") {
    echo '<p>Study storage space: <strong>default</strong></p>';
  } else {
    echo '<p>Study storage space: <strong>'.$_SESSION["studySpace"].$_SESSION["userId"].'/</strong></p>';
  }
  echo '  </div>';




  echo '  <div id="div_data_summary">';
  echo '    <h3>A summary of the input data</h3>';
  echo '    <div id="div_table-data">';
  echo '      <table id="table_data">';

  if (($_SESSION["entrySource"] == "dropbox") || ($_SESSION["entrySource"] == "hpcc")) {
    if ($_SESSION["entry_type"] == "fastq") {
      echo '        <thead>
                      <tr>
                        <th id="th_groupLabel">Group label</th>
                        <th id="th_sampleLabel">Sample label</th>
                        <th id="th_batchID">Batch</th>
                        <th id="th_r1url">R1 file URL</th>
                        <th id="th_r1md5">R1 MD5</th>';
      if ($_SESSION["paired_end"] == "pair") {
      echo '            <th id="th_r2url">R2 file URL</th>';
      echo '            <th id="th_r2md5">R2 MD5</th>'; }
      echo '          </tr>
                    </thead>
                  <tbody>';
    }
    else if ($_SESSION["entry_type"] == "bam") {
      echo '        <thead>
                      <tr>
                        <th id="th_groupLabel">Group label</th>
                        <th id="th_sampleLabel">Sample label</th>
                        <th id="th_batchID">Batch</th>';
      echo '            <th id="th_bamurl">Data URL</th>';
      echo '            <th id="th_bammd5">MD5</th>';
      echo '          </tr>
                    </thead>
                  <tbody>';
    }

  } else if ($_SESSION["entrySource"] == "geo") {
    echo '        <thead>
                    <tr>
                      <th id="th_groupLabel">Group label</th>
                      <th id="th_sampleLabel">Sample label</th>
                      <th id="th_batchID">Batch</th>
                      <th id="th_gsm">GSM ID</th>
                      <th id="th_srx">SRX ID</th>';
    echo '          </tr>
                  </thead>
                <tbody>';
  }

  for ($i = 0; $i < count($_SESSION["sampleLabel"]); $i++) {
      if ($i % 2 == 0) {
        echo '<tr>';
      } else {
        echo '<tr class="tr_color">';
      }
      echo '    <td>'.$_SESSION["groupLabel"][$i].'</td>';
      echo '    <td>'.$_SESSION["sampleLabel"][$i].'</td>';
      echo '    <td>'.$_SESSION["batchID"][$i].'</td>';
      if (($_SESSION["entrySource"] == "dropbox") || ($_SESSION["entrySource"] == "hpcc")) {
        if ($_SESSION["entry_type"] == "fastq") {
          echo '    <td>'.$_SESSION["r1url"][$i].'</td>';
          echo '    <td>'.$_SESSION["r1md5"][$i].'</td>';
          if ($_SESSION["paired_end"] == "pair") {
            echo '  <td>'.$_SESSION["r2url"][$i].'</td>';
            echo '  <td>'.$_SESSION["r2md5"][$i].'</td>';
          }
        }
        else if ($_SESSION["entry_type"] == "bam") {
          echo '  <td>'.$_SESSION["bamurl"][$i].'</td>';
          echo '  <td>'.$_SESSION["bammd5"][$i].'</td>';
        }

      }
      else if ($_SESSION["entrySource"] == "geo") {
          echo '  <td>'.$_SESSION["gsm"][$i].'</td>';
          echo '  <td>'.$_SESSION["srx"][$i].'</td>';
      }
      echo '  <tr>';
    }
    echo '    </tbody>';
    echo '  </table>';
  echo '  </div>';
  echo '</div>';

  echo '<div id="div_analysis_para">';
  $_count_tem = 0;
  foreach($_SESSION["analysis_selected"] as $k=>$v) {
    if ($v == "analysis_1") {
      echo    '<h3>Parameter settings for differential gene expression analysis</h3>';
      echo    '<div id="div_table-analysis1_param">';
      echo    ' <table id="table_analysis1_param">';
      echo    '  <thead>';
      echo    '   <th id="th_targetGroup">GROUP A</th>';
      echo    '   <th id="th_inputGroup">GROUP B</th>';
      echo    '   <th id="th_fdr">Max_FDR</th>';
      echo    '   <th id="th_lfc">Min_LFC</th>';
      echo    '   <th id="th_cooks">cooks cutoff</th>';
      echo    '   <th id="th_filtering">independent filtering</th>';
      echo    '  </thead>';

      foreach(range(0, count($_SESSION["analysis1Target"]) - 1) as $i) {
        echo  ' <tr>';
        echo  '  <td>'.implode("; ", $_SESSION["analysis1Target"][$i]).'</td>';
        echo  '  <td>'.implode("; ", $_SESSION["analysis1Input"][$i]).'</td>';
        if (isset($_SESSION["analysis1fdrCutoff"][$i])) {
          echo  '  <td>'.$_SESSION["analysis1fdrCutoff"][$i].'</td>';
          echo  '  <td>'.$_SESSION["analysis1lfcCutoff"][$i].'</td>';
          echo  '  <td>'.$_SESSION["analysis1cooksCutoff"][$i].'</td>';
          echo  '  <td>'.$_SESSION["analysis1independentFiltering"][$i].'</td>';
          echo  ' </tr>';
        } else {
          echo  '  <td>'.$_SESSION["analysis1fdrCutoff"][0].'</td>';
          echo  '  <td>'.$_SESSION["analysis1lfcCutoff"][0].'</td>';
          echo  '  <td>'.$_SESSION["analysis1cooksCutoff"][0].'</td>';
          echo  '  <td>'.$_SESSION["analysis1independentFiltering"][0].'</td>';
          echo  ' </tr>';
        }
      }

      echo    ' </table>';
      echo    '</div>';
    }

    //// Show analysis_3 specific parameters:
    if (($v == "analysis_3") || ($v == "analysis_4")) {
      if ($_count_tem == 0) {
        echo    '<h3>Parameter settings for alternative splicing and exon usage analyses</h3>';
        echo    '<div id="div_table-analysis3_param">';
        echo    ' <table id="table_analysis3_param">';
        echo    '   <thead>';
        echo    '     <th id="th_targetGroup">GROUP A</th>';
        echo    '     <th id="th_inputGroup">GROUP B</th>';
        echo    '   </thead>';
        foreach(range(0, count($_SESSION["analysis3Target"]) - 1) as $i) {
          echo  '   <tr>';
          echo  '     <td>'.implode("; ", $_SESSION["analysis3Target"][$i]).'</td>';
          echo  '     <td>'.implode("; ", $_SESSION["analysis3Input"][$i]).'</td>';
        }
        echo    ' </table>';
        echo    '</div>';
      }
      $_count_tem = 1;
    }
  }
  echo '</div>';

  echo '<div id="div_submit">';
  // echo '  <div id="div_submit_desc">';
  // echo '    <h2>If all correct, please submit below.</h2>';
  // echo '  </div>';
  echo '    <form action="includes/new_upload.inc.php" method="post">';
  echo '<section style="text-align: center; padding-bottom: 30px;">';
  echo '  <div id="div_goback" style="display: inline; margin: 15px;">';
  echo '    <button style="width: 120px; height: 40px; font-size: 18px;" type="button" id="btn_goback" name="btn_goback" onclick='."'".'location.href="new_analysis.php?goback=yes";'."'".'>Go back</button>';
  echo '  </div>';

  echo '  <div id="div_btn" style="display: inline; margin: 15px">';

  echo '      <button style="width: 120px; height: 40px; font-size: 18px;" id="btn_submit" type="submit" name="submit_new_upload">Submit</button>';

  echo '  </div>';
  echo '</section>';
  echo '    </form>';

  echo '  </div>';
  echo '</div>';
}

include("footer.html");
