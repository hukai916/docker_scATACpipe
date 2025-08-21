<?php
session_start();
$_app  = $_SERVER["PHP_SELF"];
$_app  = implode("/", array_slice(explode("/", $_app), 1, 1));

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Add in study meta info into SESSION variable:
if (!isset($_POST['submit_new_study']) && !(isset($_SESSION['study_name']))) {
  header("Location: new_study.php?no_newstudy");
  exit();
}
else {
  include("header.php");
  // $fastq_number = $_POST['newStudyFastq'];
  if (!isset($_SESSION['study_name'])) $_SESSION['study_name'] = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_POST["newStudyName"]));
  // if (!isset($_SESSION['fastq_number'])) $_SESSION['fastq_number'] = $fastq_number;
  if (!isset($_SESSION['user_genome'])) $_SESSION['user_genome'] = $_POST['user_genome'];
  if (!isset($_SESSION['paired_end'])) $_SESSION['paired_end'] = $_POST['newPairedEnd'];
  if (!isset($_SESSION['strandness'])) $_SESSION['strandness'] = $_POST['newStrandness'];
  if (!isset($_SESSION['geo'])) $_SESSION['geo'] = $_POST['newGEO'];
  // if (!isset($_SESSION['vcf'])) $_SESSION['vcf'] = $_POST['newVCF'];
  if (!isset($_SESSION['mode'])) $_SESSION['mode'] = $_POST['newMODE'];
  if (!isset($_SESSION['nplots'])) $_SESSION['nplots'] = $_POST['newNPLOTS'];
  # If not doing below, only the first element of $_POST will be passed to SESSION variable.
  // if (!isset($_SESSION['analysis_selected'])) {
  //   $_SESSION["analysis_selected"] = array("analysis_1");
  //   $_SESSION["analysis_selected"]   = array_map("trim", array_values($_POST["newAnalysis"]));
  // }

  # Above may not be neccessary.
  if (isset($_POST['newStudyName'])) $_SESSION['study_name'] = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_POST["newStudyName"]));
  if (isset($_POST['user_genome'])) {
    $_SESSION['user_genome'] = $_POST['user_genome'];
    }
  if (isset($_POST['newPairedEnd'])) {
      $_SESSION['paired_end'] = $_POST['newPairedEnd'];
    }
  if (isset($_POST['newStrandness'])) {
    $_SESSION['strandness'] = $_POST['newStrandness'];
    }
  if (isset($_POST['newGEO'])) {
    $_SESSION['geo'] = $_POST['newGEO'];
    }
  if (isset($_POST['newAnalysis'])) {
      $_SESSION["analysis_selected"]   = array_map("trim", array_values($_POST["newAnalysis"]));
    }
  if (isset($_POST['newVCF'])) {
    $_SESSION["vcf"] = $_POST['newVCF'];
  }
  if (isset($_POST['newMODE'])) {
    $_SESSION["mode"] = $_POST['newMODE'];
  }
  if (isset($_POST['newNPLOTS'])) {
    $_SESSION["nplots"] = $_POST['newNPLOTS'];
  }
  if (isset($_POST['newGSEA'])) {
      $_SESSION["gsea_selected"]   = array_map("trim", array_values($_POST["newGSEA"]));
  } else {
    $_SESSION["gsea_selected"] = [];
  }
# Retrieve GEO related info with E-utilities:
// $cmd_conda = "source ~/anaconda3/etc/profile.d/conda.sh && conda activate bioinfo";
// Note that apache user may not be able to have permission to source conda.sh?
// $cmd_esearch = "/home/huk/edirect/esearch -db gds -query "."'".trim($_SESSION['geo'], " ")."[ACCN] AND GSM[ETYP]' | /home/huk/edirect/efetch -format docsum | /home/huk/edirect/xtract -pattern DocumentSummary -element Accession,TargetObject,title";

// echo $_SESSION["paired_end"];
// exit();

// Prepare an array of GEO IDs by parsing the $_SESSION['geo']
$GEO_ID = preg_split('/,/', $_SESSION['geo']);
$GEO_ID = array_map("trim", $GEO_ID);

// New method for retrieving sample infor using wget soft.gz file. Tried esearch (too slow), GEOquery (need to connect to db, slow too). This method only require downloading soft.gz with wget, and is very fast.

$arrGSE = [];
$arrGSM = [];
$arrSRX = [];
$arrSEQ = [];
$arrSampleTitle = [];
$arrLibrary = [];
$arrProject = [];

$sampleID = -1;
$projectID = array(); // use projectID to retrieve libraryLayout info since it is not available in the SOFT meta table.
foreach($GEO_ID as $k=>$geo) {
  // echo $k." <- ID".$geo."<br>";
  // The soft.gz files all have the URL format: https://ftp.ncbi.nlm.nih.gov/geo/series/GSE84nnn/GSE84651/soft/. confirmed by looking at https://ftp.ncbi.nlm.nih.gov/geo/series
  // echo time();
  $cmd_wget = "wget -nv -O- https://ftp.ncbi.nlm.nih.gov/geo/series/".substr($geo, 0, -3)."nnn/".$geo."/soft/".$geo."_family.soft.gz | zcat";
  $output = shell_exec($cmd_wget);
  // echo time();
  // print(">:".$output."<br>");

  if (strlen($output) < 10) {
    $sampleID = $sampleID + 1;
    $arrGSE[$sampleID] = $geo;
    $arrGSM[$sampleID] = "not_found";
    $arrSRX[$sampleID] = "not_found";
    $arrSEQ[$sampleID] = "not_found";
    $arrSampleTitle[$sampleID] = "not_found";
    $arrLibrary[$sampleID] = "not_found";
    $arrProject[$sampleID] = "not_found";
  } else {
    // save needed info into array
    // echo $cmd_wget;
    $arrTem = explode("\n", $output);

    foreach($arrTem as $k=>$v) {
      if (strripos($v, "^SAMPLE = GSM") === 0) {
        $sampleID = $sampleID + 1;
        $tem = explode(" ", $v);
        $GSM = end($tem);
        $arrGSE[$sampleID] = $geo;
        $arrGSM[$sampleID] = $GSM;
        $arrSRX[$sampleID] = "not_found";
        $arrSEQ[$sampleID] = "not_found";
        $arrSampleTitle[$sampleID] = "not_found";
        $arrLibrary[$sampleID] = "not_found";
        $arrProject[$sampleID] = $projID;
      }
      if (stripos($v, "!Sample_relation = SRA") === 0) {
        if (stripos($v, "term=") > 0) {
          $tem = explode("term=", $v);
          $SRX = end($tem);
          $arrSRX[$sampleID] = $SRX;
          $arrSEQ[$sampleID] = $SRX; // Here put $SRX just as a placeholder, lateron, will replace with SRX with seq type info that is parsed from the project info via the srx id.
        }
      }

      if (stripos($v, "!Sample_library_strategy =") === 0) {
        $tem = explode("!Sample_library_strategy =", $v);
        $Library = end($tem);
        $arrLibrary[$sampleID] = $Library;
      }
      if (stripos($v, "!Sample_title = ") === 0) {
        $tem = explode("!Sample_title = ", $v);
        $SampleTitle = end($tem);
        $arrSampleTitle[$sampleID] = $SampleTitle;
      }
      if (stripos($v, "!Series_relation = BioProject:") === 0) {
        $tem = explode("bioproject/", $v);
        // print(">-tem:".$tem."<br>");
        $projID = end($tem);
        // print(">-tem:".$projID."<br>");
        array_push($projectID, $projID);
      }
    }
  }
  // for ($i = 0, $len = count($arrGSM); $i < $len; $i++) {
  //   echo $i." -> "."GSM ". $arrGSM[$i]." SRX ".$arrSRX[$i]." Lib ".$arrLibrary[$i]." title ".$arrSampleTitle[$i]."<br>";
  // }
}

// foreach($arrLibrary as $k=>$v) {
//   echo $k."- >".$v."<br>";
// }
//
// foreach($arrGSM as $k=>$v) {
//   echo $k."- >".$v."<br>";
// }

// foreach($arrProject as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
//
// exit();

// Below: only keep those GSM that are with rna-seq as library type.
$arr_gsm = [];
$arr_sampleLabel = [];
$arr_srx = [];
$arr_seq = [];
$arr_project = [];

for ($i = 0, $len = count($arrGSM); $i < $len; $i++) {
  // Must use === here:
  if ( !(stripos($arrLibrary[$i], "rna-seq") === false) or !(stripos($arrLibrary[$i], "rnaseq") === false) or !(stripos($arrLibrary[$i], "not_found") === false) ) {
    array_push($arr_gsm, $arrGSM[$i]);
    $temSampleLabel = preg_replace('/[^a-zA-Z0-9_]/', '', $arrSampleTitle[$i]); // Replace all special characters with ""
    if (!($temSampleLabel == "not_found")) {
      $temSampleLabel = $arrGSE[$i]."_".$temSampleLabel; // Add "GEO_" in front just in case sample name starts with number
    } else {
      $temSampleLabel = $arrGSE[$i]."_".$temSampleLabel;
    }
    array_push($arr_sampleLabel, $temSampleLabel);
    array_push($arr_srx, $arrSRX[$i]);
    // print(">".$arrSRX[$i]."<br>");
    array_push($arr_seq, $arrSRX[$i]);
    array_push($arr_project, $arrProject[$i]);
  }
}

// Below the arr_srx are correct: 07/08/2022:
// foreach($arr_srx as $k=>$v) {
//   echo "<br>".$k." -> ".$v;
// }

// foreach($arr_project as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
//
// exit();

// Check to see if GSM is private: if the associating project is empty, then assign not_found to the corresponding SRX.
// Below is based on: https://bootstrappers.umassmed.edu/guides/main/python_get_sra_run_ids.html, which seems not valid since 07/08/2022
$tested = [];
for ($i = 0, $len = count($arr_gsm); $i < $len; $i++) {
  $_prj = $arr_project[$i];

  if ($_prj == "not_found") {
    $arr_srx[$i] = "not_found";
  } else {
    if (array_key_exists($_prj, $tested)) {
      if ($tested[$_prj] == "not_found") {
        $arr_srx[$i] = "not_found";
      }
    } else {
      $cmd_lib = "wget "."\""."http://eutils.ncbi.nlm.nih.gov/Traces/sra/sra.cgi?save=efetch&rettype=runinfo&db=sra&term=".$_prj."\" -O- | cat ";
      $output = shell_exec($cmd_lib);

      // echo $cmd_lib."<br>";
      // echo ">:".$output."<br>";
      if (strlen($output) < 100) {
        $arr_srx[$i] = "not_found";
        $tested[$_prj] = "not_found";
      } else {
        $tested[$_prj] = "found";
      }
    }
  }
}

// foreach($arr_srx as $k=>$v) {
//   echo "<br>".$k." -> ".$v;
// }


// Check libraryLayout for each projectID:
$arrLibLayout = array();
foreach($projectID as $k=>$v) {
  // $cmd_lib = "wget "."\""."http://trace.ncbi.nlm.nih.gov/Traces/sra/sra.cgi?save=efetch&rettype=runinfo&db=sra&term=".$v."\" -O- | cat";
  $cmd_lib = "wget "."\""."http://eutils.ncbi.nlm.nih.gov/Traces/sra/sra.cgi?save=efetch&rettype=runinfo&db=sra&term=".$v."\" -O- | cat";
  $output = shell_exec($cmd_lib);

  $arrLibLines = explode("\n", $output);
  foreach($arrLibLines as $k=>$v) {
    $tem_array = explode(",", $v);
    // foreach($tem_array as $k=>$v) {
    //   echo $k." -> ".$v."<br>";
    // }
    // exit();

    if (!($k == 0)) {
      if (!empty($tem_array[15])) {
        if (in_array($tem_array[29], $arr_gsm)) {
        // if (1) {
          array_push($arrLibLayout, strtoupper($tem_array[15]));
        }
        // Below, replace arr_seq with real lib layout:
        if (in_array($tem_array[10], $arr_seq)) {
          foreach($arr_seq as $k=>$v) {
            if ($v == $tem_array[10]) {
              $arr_seq[$k] = $tem_array[15];
            }
          }
        }
      }
    }
  }
}

// Parse out the real libraryLayout info:
$realLibLayout = "not_determined";
if (in_array("SINGLE", $arrLibLayout) and in_array("PAIRED", $arrLibLayout)) {
  $realLibLayout = "MIXED";
} else if (in_array("SINGLE", $arrLibLayout)) {
  $realLibLayout = "SINGLE";
} else if (in_array("PAIRED", $arrLibLayout)) {
  $realLibLayout = "PAIRED";
}

if ($_SESSION["paired_end"] == "pair") {
  if ($realLibLayout == "SINGLE") {
    echo "<script>";
    echo '  var warningMessage = "pair_single"';
    echo "</script>";
    $_SESSION["paired_end"] = "single";
  } else if ($realLibLayout == "MIXED") {
    echo "<script>";
    echo '  var warningMessage = "pair_mixed"';
    echo "</script>";
    $_SESSION["paired_end"] = "single";
  }
} else if ($_SESSION["paired_end"] == "single") {
  if ($realLibLayout == "PAIRED") {
    echo "<script>";
    echo '  var warningMessage = "single_paired"';
    echo "</script>";
    $_SESSION["paired_end"] = "pair";
  } else if ($realLibLayout == "MIXED") {
    echo "<script>";
    echo '  var warningMessage = "single_mixed"';
    echo "</script>";
    $_SESSION["paired_end"] = "single";
  }
}


// echo "paired_end: ".$_SESSION["paired_end"];

// upload VCF file if user chose to:
$temFile = "/var/www/html/$_app/tmp/vcf/".basename($_FILES["newVCF"]["tmp_name"]);
if (isset($_FILES["newVCF"]) & !($_FILES["newVCF"]["tmp_name"] == "")) {
  if (!(move_uploaded_file($_FILES["newVCF"]["tmp_name"], $temFile))) { // Here, must use full path! This step is very fast no matter how big the file is. confirmed.
    echo "<br>Warning: VCF FILE DATA NOT UPLOADED!<br>";
    $_SESSION["analysis_vcf"] = "not_upload";
  } else { // Note that the PHP try catch can only capture exceptions onot error.
    $hpc_prefix = "/home/kh45w/umw_mccb/OneStopRNAseq/kai/vcf/";
    $char = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $randchar = substr(str_shuffle($char), 0, 20);
    $vcf = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_FILES["newVCF"]["name"]))."_".$randchar;

    $cmd_push = 'rsync'.' -aP '.$temFile.' kh45w@ghpcc06.umassrc.org:'.$hpc_prefix.$vcf;
    $cmd_delete = "rm -r ".$temFile;
    exec($cmd_push);
    shell_exec($cmd_delete); // this step is success.
    $_SESSION["analysis_vcf"] = $hpc_prefix.$vcf;
  }
} else if (!(isset($_GET["goback"]))) {
  $_SESSION["analysis_vcf"] = "not_set";
}

// upload GSEA db file if user chose to:
// foreach($_SESSION["gsea_selected"] as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }


if (in_array("default", $_SESSION["gsea_selected"])) {
  $_SESSION["analysis_gsea_default"] = "yes";
} else {
  $_SESSION["analysis_gsea_default"] = "no";
}

$_SESSION["analysis_gsea_upload"] = "not_set";

if (in_array("upload", $_SESSION["gsea_selected"])) {
  // echo $_FILES["newGSEAdbUpload"]["tmp_name"]."<br>";
  // echo basename($_FILES["newGSEAdbUpload"]["tmp_name"]);
  $temFile = "/var/www/html/$_app/tmp/gsea/".basename($_FILES["newGSEAdbUpload"]["tmp_name"]);
  if (isset($_FILES["newGSEAdbUpload"]) & !($_FILES["newGSEAdbUpload"]["tmp_name"] == "")) {
    // echo $_FILES["newGSEAdbUpload"]["tmp_name"]."<br>";
    if (!(move_uploaded_file($_FILES["newGSEAdbUpload"]["tmp_name"], $temFile))) { // Here, must use full path! This step is very fast no matter how big the file is. confirmed.
      echo "<br>Warning: GSEA db FILE DATA NOT UPLOADED!<br>";
      $_SESSION["analysis_gsea_upload"] = "not_upload";
    } else { // Note that the PHP try catch can only capture exceptions not error.
      $hpc_prefix = "/home/kh45w/umw_mccb/OneStopRNAseq/kai/gsea/";
      $char = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
      $randchar = substr(str_shuffle($char), 0, 20);
      $gsea = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_FILES["newGSEAdbUpload"]["name"]))."_".$randchar;

      $cmd_push = 'rsync'.' -aP '.$temFile.' kh45w@ghpcc06.umassrc.org:'.$hpc_prefix.$gsea;
      $cmd_delete = "rm -r ".$temFile;
      exec($cmd_push);
      shell_exec($cmd_delete); // this step is success.
      $_SESSION["analysis_gsea_upload"] = $hpc_prefix.$gsea;
    }
  } else if (!(isset($_GET["goback"]))) {
    $_SESSION["analysis_gsea_upload"] = "not_set";
  }
}

# Store session varaibles into js variables:
  echo '<script>';
  echo '  var seqType = "'.$_SESSION["paired_end"].'";';
  echo '</script>';
  if (isset($_GET["goback"])) {
    echo '<script>';
    echo '  var goback = "yes"';
    echo '</script>';
  } else {
    echo '<script>';
    echo '  var goback = "no"';
    echo '</script>';
  }

} ?>

  <html lang="en" dir="ltr">
    <head>
      <link rel="stylesheet" href="CSS/style_new_sample.css">
    </head>

    <body>
      <div id="main-div">
        <div id="div_0">
          <!-- <form action="includes/logout.inc.php" method="post">
            <button id="btn-logout" name="submit-logout">Logout</button>
          </form> -->
          <?php echo "<h1>New Study: " .$_SESSION["study_name"]."</h1>"; ?>
        </div>

        <div id="desc-geo">
          <!-- <h2>"Group labels" are parsed from "Sample labels", correct the wrong ones and fix the "Batch" column if needed:</h2> -->
          <h2>Group labels are parsed from the corresponding sample labels automatically to indicate the biological condition of each sample. Biological replicates must share the same group label. Otherwise, the analysis results are not valid. Group label examples are control, treated, drug1, drug2, WT, and KO.<br><br>Please make sure batches are assigned correctly and only modify batch numbers if the samples were truly prepared as different batches, e.g., by different researchers, in different dates, or with different batches of reagents. Otherwise, the analysis results are not valid.<br><br>Please note that it’s not allowed to have any batch assignment that leads to 0 degree of freedom for the error term, e.g., batch 1 assigned to one group and batch 2 to the other group. Every group under comparison must contain all batches.
          </h2>

          <!-- <input type="file" name="" value="">Excel -->
        </div>

        <div id="div-warning">
          <h2 id="h2-warning"></h2>
        </div>

        <div id="div_dataInput">
          <form id="sample_form" action="new_analysis.php" method="post">
            <input type="hidden" id="seqDetect" name="seqDetect" value="tobeset">
            <div class="input_data" id="input_data">
              <table id="data_table">
                <tr>
                  <th id="th_groupLabel_geo">Group label</th>
                  <th id="th_sampleLabel_geo">Sample label</th>
                  <th id="th_batchID_geo">Batch</th>
                  <th id="th_gsm_geo">GSM ID</th>
                  <th id="th_srx_geo">SRX ID</th>
                  <th id="th_seq_geo">Seq type</th>
                  <!-- <th id="th_r2url">R2_URL</th> -->
                  <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>
                </tr>
              </table>
            </div>

            <script>
                function addDataFunc() {
                  var html = "";
                  html += "<tr>";
                  html += ' <td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required></td>';
                  html += ' <td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required></td>';
                  html += ' <td><input id="tinput_batchID" class="batchID" name="batchID[]" value=1 required></td>';
                  html += ' <td><input id="tinput_gsm" name="gsm[]" required></td>';
                  html += ' <td><input id="tinput_srx" name="srx[]"></td>';
                  html += ' <td><input id="tipnut_seq" name="seq[]"></td>';

                  html += ' <td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                  html += "</tr>";

                  count_radio += 1; // The absoluate value of count_radio doesn't matter as long as it is unique
                  $("#data_table").append(html);
                }

                function addDataFuncFromArr(group, sample, gsm, srx, seq, batch) {
                  var html = "";
                  html += "<tr>";
                  html += ' <td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" value=' + group + ' required></td>';
                  html += ' <td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" value=' + sample + ' required></td>';
                  html += ' <td><input id="tinput_batchID" class="batchID" name="batchID[]" value=' + batch + ' required></td>';
                  html += ' <td><input id="tinput_gsm" name="gsm[]" value=' + gsm + ' required></td>';
                  html += ' <td><input id="tinput_srx" name="srx[]" value=' + srx + ' required></td>';
                  html += ' <td><input id="tinput_seq" class="tinput_seq" name="seq[]" value=' + seq + ' required></td>';

                  html += ' <td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                  html += "</tr>";

                  count_radio += 1; // The absoluate value of count_radio doesn't matter as long as it is unique
                  $("#data_table").append(html);
                }

                var count_radio = 0; // if put count_radio within $(documebt).ready(function () {...}), it won't be called by getScript due to scope reason.

                // Read php array into javascript array variable using json_encode:
                var arr_gsm = <?php echo json_encode($arr_gsm); ?>;
                var arr_srx = <?php echo json_encode($arr_srx); ?>;
                var arr_seq = <?php echo json_encode($arr_seq); ?>;
                var arr_sampleLabel = <?php echo json_encode($arr_sampleLabel); ?>;

                if (goback == "yes") {
                  var arr_gsm = <?php echo json_encode($_SESSION["gsm"]); ?>;
                  var arr_srx = <?php echo json_encode($_SESSION["srx"]); ?>;
                  var arr_seq = <?php echo json_encode($_SESSION["seq"]); ?>;
                  var arr_sampleLabel = <?php echo json_encode($_SESSION["sampleLabel"]); ?>;
                  var arr_groupLabel  = <?php echo json_encode($_SESSION["groupLabel"]); ?>;
                  var arr_batch       = <?php echo json_encode($_SESSION["batchID"]); ?>;
                }

                // console.log(arr_gsm);

                for (var i = 0; i < arr_gsm.length; i++) {
                  groupLabel = arr_sampleLabel[i].replace(/\d+$/, ""); // auto parse group label from sample label by removing trailing numbers
                  if (goback == "yes") {
                    groupLabel = arr_groupLabel[i];
                    addDataFuncFromArr(groupLabel, arr_sampleLabel[i], arr_gsm[i], arr_srx[i], arr_seq[i], arr_batch[i]);
                  } else if (goback == "no") {
                    addDataFuncFromArr(groupLabel, arr_sampleLabel[i], arr_gsm[i], arr_srx[i], arr_seq[i], 1);
                  }
                }

                $(document).ready(function() {
                  $(document).on("click", ".data_add", function() {addDataFunc()} );
                  $(document).on("click", ".data_remove", function() {
                    $(this).closest("tr").remove();
                  });
                  $(document).on("click", ".data_remove", getNotice);
                });
            </script>

            <section style="text-align: center; padding-bottom: 30px;">
              <div id="div_goback">
                <button id="btn_goback" type="button" name="" id="btn_goback" onclick="location.href='new_study.php?goback=yes';">Go back</button>
              </div>

              <div id="div_submit">
                <button id="btn_submit" type="submit" name="create_new_button" id="btn_submit">Submit</button>
                <!-- if naming button as submit, it will conflict with form.submit: https://stackoverflow.com/questions/833032/submit-is-not-a-function-error-in-javascript -->
                <!-- <p><a href=new_study_dropbox.php>Go back</a>.</p> -->
              </div>
            </section>



          </form>
        </div>
      </div>
      <?php include("footer.html"); ?>
    </body>

    <!-- Add Sample Name validity check: -->
    <script>
    $("#sample_form").on("submit", function(event) {
    //event.preventDefault(); // Disable the default submit event, perform check on input data first before submit.
                              // We eventually would like to run the default submit after user solves all alerts. so comment it out.
    var e = event; //// Must be here, otherwise the scope of e won't reach callback of ajax.
    var form = this; // make the scope of this form global so that ajax can access.
    var form_data = $(this).serialize();
    // confirm('Click OK to validate your inputs, it may take a few seconds...');
    $.ajax({
      async: false, //// Must be here
      url: "validate_data1.php",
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

  <!-- Add warning message regarding the paired end or single end. -->
    <!-- <script>
      var div = document.querySelector("#h2-warning");
      if (warningMessage == "pair_single") {
        var text = "Warning: user specified PE, but SE detected, will use SE instead!";
      } else if (warningMessage == "pair_mixed") {
        var text = "Warning: user specified PE, but mixed type detected, will use SE instead!";
      } else if (warningMessage == "single_paired") {
        var text = "Warning: user specified SE, but PE detected, will use PE instead!";
      } else if (warningMessage == "single_mixed") {
        var text = "Warning: user specified SE, but mixed type detected, will use SE!";
      }
      div.innerHTML = text;
    </script> -->

  <!-- Check the seq type and update the warning message after each click of DELETE -->
    <script>
      const getNotice = function() {
        let div2 = document.querySelector("#h2-warning");
        let _input = document.querySelector("#seqDetect");
        let _msg = "", _msgDisplay = "";
        let seqArr = [...document.querySelectorAll(".tinput_seq")];

        if (seqArr.every(function(elem) {
            return elem.value.toString().toLowerCase() == "paired";
        })) {
          _msg = "paired";
        } else if (seqArr.every(function(elem) {
            return elem.value.toString().toLowerCase() == "single";
        })) {
          _msg = "single";
        } else {
          _msg = "mixed";
        }

        if (_msg == "paired") {
          _msgDisplay = "Notice: all samples are from PAIRED-END libraries, the paired-end pipeline will be leveraged.<br><br>Notice (external users): if more than 24 samples, pls split them into multiple jobs.<br>Alternatively, download the COUNT table from GEO (if provided in the supplementary file) and use our COUNT entry to submit.";
          _input.value = "pair";
        } else if (_msg == "single") {
          _msgDisplay = "Notice: all samples are from SINGLE-END libraries, the single-end pipeline will be leveraged.<br><br>Notice (external users): if more than 24 samples, pls split them into multiple jobs.<br>Alternatively, download the COUNT table from GEO (if provided in the supplementary file) and use our COUNT entry to submit.";
          _input.value = "single";
        } else {
          _msgDisplay = "Notice: samples are with mixed seq types, the single-end pipeline will be leveraged.<br><br>Notice (external users): if more than 24 samples, pls split them into multiple jobs.<br>Alternatively, download the COUNT table from GEO (if provided in the supplementary file) and use our COUNT entry to submit.";
          _input.value = "single";
        }
        div2.innerHTML = _msgDisplay;
        console.log(_msg);
      }

      getNotice();

      // console.log(_msg);
    </script>

  </html>
