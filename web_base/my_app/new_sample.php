<?php
session_start();
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// foreach($_POST as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
$_app  = $_SERVER["PHP_SELF"];
$_app  = implode("/", array_slice(explode("/", $_app), 1, 1));
if (empty($_app)) {
  $_app = "OneStopRNAseq";
}

// Add in study meta info into SESSION variable:
if (!isset($_POST['submit_new_study']) && !(isset($_SESSION['study_name']))) {
  header("Location: new_study.php?no_newstudy");
  exit();
}
else {
  include("header.php");
  // $fastq_number = $_POST['newStudyFastq'];
  // if (!isset($_SESSION['study_name'])) $_SESSION['study_name'] = preg_replace('/\s+/', '_', trim($_POST["newStudyName"]));
  if (!isset($_SESSION['study_name'])) $_SESSION['study_name'] = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_POST["newStudyName"]));
  // if (!isset($_SESSION['fastq_number'])) $_SESSION['fastq_number'] = $fastq_number;
  if (!isset($_SESSION['user_genome'])) $_SESSION['user_genome'] = $_POST['user_genome'];
  if (!isset($_SESSION['paired_end'])) $_SESSION['paired_end'] = $_POST['newPairedEnd'];
  if (!isset($_SESSION['strandness'])) $_SESSION['strandness'] = $_POST['newStrandness'];
  // if (!isset($_SESSION['vcf'])) $_SESSION['vcf'] = $_POST['newVCF'];
  if (!isset($_SESSION['mode'])) $_SESSION['mode'] = $_POST['newMODE'];
  if (!isset($_SESSION['nplots'])) $_SESSION['nplots'] = $_POST['newNPLOTS'];
  # If not doing below, only the first element of $_POST will be passed to SESSION variable.
  // if (!isset($_SESSION['analysis_selected'])) {
  //   $_SESSION["analysis_selected"] = array("analysis_1");
  //   $_SESSION["analysis_selected"]   = array_map("trim", array_values($_POST["newAnalysis"]));
  // }

  # Above may not be neccessary. Not true, if "go back" from later pages, need to verify using the above lines.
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
  if (isset($_POST['newExonOnly'])) {
    $_SESSION['exon_only'] = $_POST['newExonOnly'];
    }
  if (isset($_POST['newAnalysis'])) {
      $_SESSION["analysis_selected"]   = array_map("trim", array_values($_POST["newAnalysis"]));
    }
  if (isset($_POST['newVCF'])) {
    $_SESSION["vcf"] = $_POST['newVCF'];
  } else {
    $_SESSION["vcf"] = "not_set";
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

// upload VCF file if user chose to:
$temFile = "/var/www/html/$_app/tmp/vcf/".basename($_FILES["newVCF"]["tmp_name"]);
if (isset($_FILES["newVCF"]) & !($_FILES["newVCF"]["tmp_name"] == "")) {
  if (!(move_uploaded_file($_FILES["newVCF"]["tmp_name"], $temFile))) { // Here, must use full path! This step is very fast no matter how big the file is. confirmed.
    echo "<br>Warning: VCF FILE DATA NOT UPLOADED!<br>";
    $_SESSION["analysis_vcf"] = "not_upload";
  } else { // Note that the PHP try catch can only capture exceptions not error.
    $hpc_prefix = "/home/kh45w/umw_mccb/OneStopRNAseq/kai/vcf/";
    $char = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $randchar = substr(str_shuffle($char), 0, 20);
    $vcf = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_FILES["newVCF"]["name"]))."_".$_SESSION['userId']."_".$randchar;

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
      // $hpc_prefix = "/home/kh45w/umw_mccb/OneStopRNAseq/kai/gsea/"; // Old
      $hpc_prefix = "/project/umw_mccb/OneStopRNAseq/conda/envs/OneStopRNAseq_20210130/snakemake/meta/gsea_db/";
      $char = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
      $randchar = substr(str_shuffle($char), 0, 20);
      $gsea = preg_replace('/[^a-zA-Z0-9_.]/', '_', trim($_FILES["newGSEAdbUpload"]["name"]))."_".$_SESSION['userId']."_".$randchar;

      $cmd_push = 'rsync'.' -aP '.$temFile.' kh45w@ghpcc06.umassrc.org:'.$hpc_prefix.$gsea;
      $cmd_delete = "rm -r ".$temFile;
      exec($cmd_push);
      #shell_exec($cmd_delete); // this step is success.
      $_SESSION["analysis_gsea_upload"] = $hpc_prefix.$gsea;
    }
  } else if (!(isset($_GET["goback"]))) {
    $_SESSION["analysis_gsea_upload"] = "not_set";
  }
}




// foreach($_POST as $k=>$v) {
//   echo $k." -> ".$v.'<br>';
// }
//
// exit();
// $_SESSION["analysis_vcf"]: not_set, not_upload, path_to_vcf_file_on_hpcc

# Store session varaibles into js variables:
  echo '<script>';
  echo '  var seqType = "'.$_SESSION["paired_end"].'";';
  if (isset($_GET["goback"])) {
    echo ' var goback_sample = "yes"';
  } else {
    echo ' var goback_sample = "no"';
  }
  echo '</script>';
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

        <div id="desc-dropbox">
          <h2>Please enter your data below or upload an Excel file:</h2>
          <?php
            // echo "entrySource: ".$_SESSION["entrySource"]."<br>";
            // echo "entry_type: ".$_SESSION["entry_type"];
            if ($_SESSION["entry_type"] == "fastq") {
              if ($_SESSION["entrySource"] == "dropbox") {
                echo '<a class="a-download" href="examples_files/example_data_PE.xlsx" download>Excel template</a>';
              } else if ($_SESSION["entrySource"] == "hpcc") {
                echo '<a class="a-download" href="examples_files/example_data_PE_hpcc.xlsx" download>Excel template</a>';
              }
            } else if ($_SESSION["entry_type"] == "bam") {
              if ($_SESSION["entrySource"] == "dropbox") {
                echo '<a class="a-download" href="examples_files/example_data_bam.xlsx" download>Excel template</a>';
              } else if ($_SESSION["entrySource"] == "hpcc") {
                echo '<a class="a-download" href="examples_files/example_data_bam_hpcc.xlsx" download>Excel template</a>';
              }
            }
           ?>

          <input type="file" id="fileUpload">
          <input type="button" id="upload" value="Upload" onclick="Upload()" />
          <h2>Group labels should indicate the biological condition of each sample and biological replicates must share the same group label. Otherwise, the analysis results are not valid. Group label examples are control, treated, drug1, drug2, WT, and KO.<br><br>By default, batches are set to 1 indicating that all samples are from the same batch. Please make sure batches are assigned correctly and only modify batch numbers if the samples were truly prepared as different batches, e.g., by different researchers, in different dates, or with different batches of reagents. Otherwise, the analysis results are not valid.<br><br>Please note that it’s not allowed to have any batch assignment that leads to 0 degree of freedom for the error term, e.g., batch 1 assigned to one group and batch 2 to the other group. Every group under comparison must contain all batches.
          </h2>
          <!-- <input type="file" name="" value="">Excel -->
        </div>

        <div id="div_dataInput">
          <!-- <div class="folderPath">
            <h2>Or pls specify the folder path</h2>
            <input type="text" name="" value="">
            <button type="button" name="button">Confirm</button>
          </div> -->

          <!-- file broswer div for internal users -->
          <div class="fileTree" style="display: none">
            <h2>You can browse files on your GHPCC space and auto fill the table below:</h2>
            <div class="curDirWrapper">
              <p id="currentDir">Current directory:&nbsp;<span></span></p>
              <button id="useDir">Auto fill</button>
              <button id="showContentDir" type="button" name="button">Show content</button>
            </div>

            <div class="subDirWrapper">
              <span id="subDirSelect">Sub directories:<select id="choose-dir" name="">
                <option value="">default</option>
              </select>
              </span>
              <button id="changeDir">Change</button>
            </div>

            <div id="dirContent" style="display: none">
              <textarea id="dirTextarea"></textarea>
            </div>


          </div>

          <form id="sample_form" action="new_analysis.php" method="post">
            <div class="input_data" id="input_data">
              <table id="data_table">
                <tr>
                  <th id="th_groupLabel">Group label</th>
                  <th id="th_sampleLabel">Sample label</th>
                  <th id="th_batchID">Batch</th>
                  <?php
                  if ($_SESSION["entry_type"] == "fastq") {
                    if ($_SESSION["entrySource"] == "hpcc") {
                      echo '<th id="th_r1url">R1 file path</th>';
                    } else {
                      echo '<th id="th_r1url">R1 file URL</th>';
                    }

                    echo '<th id="th_r1md5">R1 MD5</th>';
                    if ($_SESSION["paired_end"] == "pair") {
                      if ($_SESSION["entrySource"] == "hpcc") {
                        echo '<th id="th_r2url">R2 file path</th>';
                      } else {
                        echo '<th id="th_r2url">R2 file URL</th>';
                      }
                      echo '<th id="th_r2md5">R2 MD5</th>';
                    }
                  }
                  else if ($_SESSION["entry_type"] == "bam") {
                    if ($_SESSION["entrySource"] == "hpcc") {
                      echo '<th id="th_bam">bam file path</th>';
                    } else {
                      echo '<th id="th_bam">bam file URL</th>';
                    }
                    echo '<th id="th_md5">bam MD5</th>';
                  }
                  ?>
                  <!-- <th id="th_r2url">R2_URL</th> -->
                  <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>
                </tr>
              </table>
            </div>

            <!-- Save $_SESSION["entry_type"] and $_SESSION["entrySource"] to JS variable. -->
            <?php
            echo '<script>var entry_type="'.$_SESSION["entry_type"].'"</script>';
            echo '<script>var entry_source="'.$_SESSION["entrySource"].'"</script>';
             ?>

            <script>
                function addDataFunc() {
                  var html = "";
                  html += "<tr>";
                  html += ' <td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required></td>';
                  html += ' <td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required></td>';
                  html += ' <td><input id="tinput_batchID" class="batchID" name="batchID[]" value=1 required></td>';

                  console.log(entry_type);

                  if (entry_type == "fastq") {
                    html += ' <td><input id="tinput_r1url" name="r1url[]" required></td>';
                    html += ' <td><input id="tinput_r1md5" name="r1md5[]"></td>';
                    if (seqType == "pair") {
                      html += "Here: " + seqType;
                      html += ' <td><input id="tinput_r2url" name="r2url[]" required></td>';
                      html += ' <td><input id="tinput_r2md5" name="r2md5[]"></td>';
                    }
                  } else if (entry_type == "bam") {
                      html += ' <td><input id="tinput_bam" name="bamurl[]" required></td>';
                      html += ' <td><input id="tinput_md5" name="bammd5[]"></td>';
                  }

                  html += ' <td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                  html += "</tr>";

                  count_radio += 1; // The absoluate value of count_radio doesn't matter as long as it is unique
                  $("#data_table").append(html);
                }

                function addDataFunc2() {

                  temArr = ["groupLabel", "sampleLabel", "batchID", "r1url", "r1md5", "r2url", "r2md5", "bamurl", "bammd5"];
                  var groupLabel = <?php
                                      if (isset($_SESSION["groupLabel"])) {
                                        echo json_encode($_SESSION["groupLabel"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  var sampleLabel = <?php
                                      if (isset($_SESSION["sampleLabel"])) {
                                        echo json_encode($_SESSION["sampleLabel"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;
                  var batchID = <?php
                                      if (isset($_SESSION["batchID"])) {
                                        echo json_encode($_SESSION["batchID"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;
                  console.log("batchID:" + batchID);

                  var r1url = <?php
                                      if (isset($_SESSION["r1url"])) {
                                        echo json_encode($_SESSION["r1url"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  var r1md5 = <?php
                                      if (isset($_SESSION["r1md5"])) {
                                        echo json_encode($_SESSION["r1md5"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  var r2url = <?php
                                      if (isset($_SESSION["r2url"])) {
                                        echo json_encode($_SESSION["r2url"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;
                  var r2md5 = <?php
                                      if (isset($_SESSION["r2md5"])) {
                                        echo json_encode($_SESSION["r2md5"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  var bamurl = <?php
                                      if (isset($_SESSION["bamurl"])) {
                                        echo json_encode($_SESSION["bamurl"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  var bammd5 = <?php
                                      if (isset($_SESSION["bammd5"])) {
                                        echo json_encode($_SESSION["bammd5"]);
                                      } else {
                                        echo "\"\"";
                                      }
                                    ?>;

                  console.log(groupLabel);

                  for (let i = 0; i < groupLabel.length; i++) {

                    var html = "";
                    html += "<tr>";
                    html += ' <td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required value=' + groupLabel[i] + '></td>';
                    html += ' <td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required value=' + sampleLabel[i] + '></td>';
                    html += ' <td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=' + batchID[i] + '></td>';

                    console.log("entry_type: " + entry_type);
                    console.log("seqType: " + seqType);

                    if (entry_type == "fastq") {
                      html += ' <td><input id="tinput_r1url" name="r1url[]" required value=' + r1url[i] + '></td>';
                      html += ' <td><input id="tinput_r1md5" name="r1md5[]" value=' + r1md5[i] + '></td>';
                      if (seqType == "pair") {
                        // html += "Here: " + seqType;
                        html += ' <td><input id="tinput_r2url" name="r2url[]" required value=' + r2url[i] + '></td>';
                        html += ' <td><input id="tinput_r2md5" name="r2md5[]" value=' + r2md5[i] + '></td>';
                      }
                    } else if (entry_type == "bam") {
                        html += ' <td><input id="tinput_bam" name="bamurl[]" required value=' + bamurl[i] + '></td>';
                        html += ' <td><input id="tinput_md5" name="bammd5[]" value=' + bammd5[i] + '></td>';
                    }

                    html += ' <td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                    html += "</tr>";

                    count_radio += 1; // The absoluate value of count_radio doesn't matter as long as it is unique
                    $("#data_table").append(html);
                  }

                }


                var count_radio = 0; // if put count_radio within $(documebt).ready(function () {...}), it won't be called by getScript due to scope reason.
                // addDataFunc(); // Show one row for user to input:

                console.log("this is goback_sample: " + goback_sample);

                if (!(goback_sample == "yes")) {
                  addDataFunc();
                } else {



                  addDataFunc2();
                }

                $(document).ready(function() {
                  $("#populateData1").click(function() {
                    var btn = document.getElementById("populateData1");
                    // $(document).load("input_example1.php");
                    if (!(btn.innerHTML == "Clear")) {
                      if (entry_type == "fastq") {
                        if (entry_source == "dropbox") {
                          $.getScript("js/input_example1.js");
                        } else if (entry_source == "hpcc") {
                          $.getScript("js/input_example1_hpcc.js");
                        }
                      } else if (entry_type == "bam") {
                        if (entry_source == "dropbox") {
                          $.getScript("js/input_example1_bam.js");
                        } else if (entry_source == "hpcc") {
                          $.getScript("js/input_example1_bam_hpcc.js");
                        }
                      }
                      btn.innerHTML = "Clear";
                    } else {
                      btn.innerHTML = "Example 1";
                      if (entry_type == "fastq") {
                        $.getScript("js/input_example1_empty.js");
                      } else if (entry_type = "bam") {
                        $.getScript("js/input_example1_bam_empty.js");
                      }

                    }// JQuery getScript is cool!
                  });

                  $(document).on("click", ".data_add", function() {addDataFunc()} );
                  $(document).on("click", ".data_remove", function() {
                    $(this).closest("tr").remove();
                  });
                });
            </script>

            <!-- Below are for parsing Excel files -->
            <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/xlsx.full.min.js"></script>
            <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/jszip.js"></script>
            <script type="text/javascript">
              function Upload() {
                //Reference the FileUpload element.
                var fileUpload = document.getElementById("fileUpload");

                //Validate whether File is valid Excel file.
                var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.xls|.xlsx)$/;
                console.log(fileUpload.value.toLowerCase());
                if (regex.test(fileUpload.value.toLowerCase())) {
                    if (typeof (FileReader) != "undefined") {
                        var reader = new FileReader();

                        //For Browsers other than IE.
                        if (reader.readAsBinaryString) {
                            reader.onload = function (e) {
                                ProcessExcel(e.target.result);
                                document.querySelector("#fileUpload").value = "";
                            };
                            reader.readAsBinaryString(fileUpload.files[0]);
                        } else {
                            //For IE Browser.
                            reader.onload = function (e) {
                                var data = "";
                                var bytes = new Uint8Array(e.target.result);
                                for (var i = 0; i < bytes.byteLength; i++) {
                                    data += String.fromCharCode(bytes[i]);
                                }
                                ProcessExcel(data);
                                document.querySelector("#fileUpload").value = "";
                            };
                            reader.readAsArrayBuffer(fileUpload.files[0]);
                        }
                    } else {
                        alert("This browser does not support HTML5.");
                    }
                } else {
                    alert("Please upload a valid Excel file (no space within file name).");
                }
              };

              function ProcessExcel(data) {
                  //Read the Excel File data.
                  var workbook = XLSX.read(data, {
                      type: 'binary'
                  });

                  //Fetch the name of First Sheet.
                  var firstSheet = workbook.SheetNames[0];

                  //Read all rows from First Sheet into an JSON array.
                  var excelRows = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[firstSheet]);

                  // get data_table and add header row:
                  $("#data_table tr").remove();

                  if (entry_type == "fastq") {
                    if (seqType == "pair") {
                      var html = '';
                      html  = '<tr>';
                      html += ' <th id="th_groupLabel">Group label</th>';
                      html += ' <th id="th_sampleLabel">Sample label</th>';
                      html += ' <th id="th_batchID">Batch</th>';
                      if (entry_source == "hpcc") {
                        html += ' <th id="th_r1url">R1 file path</th>';
                      } else {
                        html += ' <th id="th_r1url">R1 file URL</th>';
                      }
                      html += ' <th id="th_r1md5">R1 MD5</th>';
                      if (entry_source == "hpcc") {
                        html += ' <th id="th_r2url">R2 file path</th>';
                      } else {
                        html += ' <th id="th_r2url">R2 file URL</th>';
                      }

                      html += ' <th id="th_r2md5">R2 MD5</th>';
                      html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
                      html += '</tr>';
                      // test:
                      console.log(excelRows);

                      // add data row from Excel file:
                      for (var i = 0; i < excelRows.length; i++) {
                        // must replace potential spaces in sample and group label, otherwise won't properly displayed in the table.
                        excelRows[i]["Sample label"] = excelRows[i]["Sample label"].replace(/[- ]/g,"_");
                        excelRows[i]["Group label"] = excelRows[i]["Group label"].replace(/[- ]/g,"_");

                        // Placeholders for MD files otherwise MD5 will be regarded as undefined and can cause problems.
                        if (!excelRows[i].hasOwnProperty("R1 MD5")) {
                          excelRows[i]["R1 MD5"] = "";
                        }
                        if (!excelRows[i].hasOwnProperty("R2 MD5")) {
                          excelRows[i]["R2 MD5"] = "";
                        }

                        // Use either URL or path:
                        if (excelRows[i]["R1 file URL"] === undefined) {
                          excelRows[i]["R1 file URL"] = excelRows[i]["R1 file path"];
                        }
                        if (excelRows[i]["R2 file URL"] === undefined) {
                          excelRows[i]["R2 file URL"] = excelRows[i]["R2 file path"];
                        }
                        if (excelRows[i]["Data URL"] === undefined) {
                          excelRows[i]["Data URL"] = excelRows[i]["Data path"];
                        }

                        html += '<tr>';
                        html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=' + excelRows[i]["Group label"] + '></input></td>';
                        html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=' + excelRows[i]["Sample label"] + '></input></td>';
                        html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=' + excelRows[i]["Batch"] + '></input></td>';
                        html += '<td><input id="tinput_r1url" class="sampleLabel" name="r1url[]" required type="text" value=' + excelRows[i]["R1 file URL"] + '></input></td>';
                        html += '<td><input id="tinput_r1md5" class="sampleLabel" name="r1md5[]" type="text" value=' + excelRows[i]["R1 MD5"] + '></input></td>';
                        html += '<td><input id="tinput_r2url" class="sampleLabel" name="r2url[]" required type="text" value=' + excelRows[i]["R2 file URL"] + '></input></td>';
                        html += '<td><input id="tinput_r2md5" class="sampleLabel" name="r2md5[]" type="text" value=' + excelRows[i]["R2 MD5"] + '></input></td>';

                        html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                        html += "</tr>";
                      }
                      count_radio = excelRows.length;
                      $("#data_table").append(html);
                    } else if (seqType == "single") {
                      var html = '';
                      html  = '<tr>';
                      html += ' <th id="th_groupLabel">Group label</th>';
                      html += ' <th id="th_sampleLabel">Sample label</th>';
                      html += ' <th id="th_batchID">Batch</th>';
                      if (entry_source == "hpcc") {
                        html += ' <th id="th_r1url">R1 file path</th>';
                      } else {
                        html += ' <th id="th_r1url">R1 file URL</th>';
                      }
                      html += ' <th id="th_r1md5">R1 MD5</th>';
                      html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
                      html += '</tr>';
                      // add data row from Excel file:
                      for (var i = 0; i < excelRows.length; i++) {
                        html += '<tr>';
                        html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=' + excelRows[i]["Group label"] + '></input></td>';
                        html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=' + excelRows[i]["Sample label"] + '></input></td>';
                        html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=' + excelRows[i]["Batch"] + '></input></td>';
                        html += '<td><input id="tinput_r1url" class="sampleLabel" name="r1url[]" required type="text" value=' + excelRows[i]["R1 file URL"] + '></input></td>';
                        html += '<td><input id="tinput_r1md5" class="sampleLabel" name="r1md5[]" type="text" value=' + excelRows[i]["R1 MD5"] + '></input></td>';

                        html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                        html += "</tr>";
                      }
                      count_radio = excelRows.length;
                      $("#data_table").append(html);
                    }
                  }
                  else if (entry_type == "bam") {
                    var html = '';
                    html  = '<tr>';
                    html += ' <th id="th_groupLabel">Group label</th>';
                    html += ' <th id="th_sampleLabel">Sample label</th>';
                    html += ' <th id="th_batchID">Batch</th>';
                    html += ' <th id="th_bam">bam file URL</th>';
                    html += ' <th id="th_md5">bam MD5</th>';
                    html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
                    html += '</tr>';

                    // add data row from Excel file:
                    for (var i = 0; i < excelRows.length; i++) {
                     html += '<tr>';
                     html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=' + excelRows[i]["Group label"] + '></input></td>';
                     html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=' + excelRows[i]["Sample label"] + '></input></td>';
                     html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=' + excelRows[i]["Batch"] + '></input></td>';
                     html += '<td><input id="tinput_bam" class="sampleLabel" name="bamurl[]" required type="text" value=' + excelRows[i]["Data URL"] + '></input></td>';
                     html += '<td><input id="tinput_md5" class="sampleLabel" name="bammd5[]" type="text" value=' + excelRows[i]["MD5"] + '></input></td>';

                     html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                     html += "</tr>";
                    }
                    count_radio = excelRows.length;
                    $("#data_table").append(html);
                  }
              };
            </script>

            <section id="buttons" style="text-align: center; padding-bottom: 30px;">
              <div id="btn_example1">
                <button class="btn-bottom" type="button" id="populateData1">Example 1</button>
              </div>

              <div id="div_goback">
                <button class="btn-bottom" type="button" id= "btn_goback" onclick="location.href='new_study.php?goback=yes';">Go back</button>
              </div>

              <div id="div_submit">
                <button class="btn-bottom" id="btn_submit" type="submit" name="create_new_button" id="btn_submit">Submit</button>
                <!-- if naming button as submit, it will conflict with form.submit: https://stackoverflow.com/questions/833032/submit-is-not-a-function-error-in-javascript -->
                <!-- <p><a href=new_study_dropbox.php>Go back</a>.</p> -->
              </div>
            </section>
          </form>
        </div>
      </div>
      <?php
      // foreach($_SESSION["analysis_selected"] as $k=>$v) {
      //   echo $k." -> ".$v."<br>";
      // }
      // exit();
      include("footer.html"); ?>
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
          // e.preventDefault(); //// for debug;
        } else if (res.includes("ERROR")) { // if only ERRORs are detected but not WARNINGs
          alert("Please correct the ERRORs:" + res);
          e.preventDefault(); //// Must be here
        } else if (res.includes("WARNING")) {
          let re = confirm("Please double check the WARNINGs, click cancel to edit:" + res);
          if (!re) {
            e.preventDefault(); //// Must be here
          }
        }

        // else {
        //
        //   //form.submit(); //use naive js form submit to avoid the JQuery preventDefault. if using JQuery submit, it returns the same form handler and get prevented again.
        //   //document.getElementById("sample_form").submit(form_data);
        // }
      }}).fail(function (res) {
          console.log("fail here: " + res);
          e.preventDefault();
          });
    });
    </script>

    <!-- Add file tree browser -->
    <script>
      // initial dir: set to fetching
      let curDir = document.querySelector("#currentDir span");
      curDir.innerHTML = "fetching ...";

      // Only show this option if entry_source == hpcc:
      if (entry_source == "hpcc") {
        document.querySelector(".fileTree").style.display = "block";
      }

      // retrieve initial dir: set to ~/ after ajax fetching sub dir
      // let data_cur_dir = { "hpcc-id": localStorage.getItem("hpccID"),
      //                      "hpcc-pw": localStorage.getItem("hpccPW"),
      //                      "hpcc-dir": "/home/" + localStorage.getItem("hpccID") + "/"
      //                    };
      console.log("from localStorage ID: " + localStorage.getItem("hpccID"));
      console.log("from localStorage PW: " + localStorage.getItem("hpccPW"));
      let getSubDir = function(_curDir) {
        let data_cur_dir = { "hpcc-id": localStorage.getItem("hpccID"),
                             "hpcc-pw": localStorage.getItem("hpccPW"),
                             "hpcc-dir": _curDir
                           };
        curDir.innerHTML = "fetching ...";
        $.ajax({
          url: "includes/find_subdir.inc.php",
          method: "POST",
          data: data_cur_dir,
          dataType: "json", // To auto convert php returned json value
        }).done(function(res) {
         let hpcc_status = res["hpcc_login"],
             sub_dir     = res["sub_dir"];
         console.log("hpcc status: " + hpcc_status);
         if (hpcc_status == "failed") {
           curDir.innerHTML = "failed!"
         } else {
           console.log("hpcc subdir: " + sub_dir);
           // curDir.innerHTML = "/home/" + localStorage.getItem("hpccID");
           curDir.innerHTML = _curDir;

           let selectDir = document.querySelector("#choose-dir");
           $("#choose-dir").empty(); // remove existing options
           subArr = res["sub_dir"].split("\n").filter(function(elem) {
             return elem != ""; // remove the last "\n" line.
           }).filter(function(elem) {
             return !elem.includes("No such file or directory"); // remove none found lines
           });
           // add current and parent folders:
           let tem = _curDir.split("/");
           let _parDir = tem.splice(0,tem.length-2).join("/");
           _parDir = _parDir + "/";
           if (!(_parDir == "/home/")) { // don't allow user to list folders under /home/ dir
             subArr = [_parDir,_curDir,...subArr];
           } else {
             subArr = [_curDir,...subArr];
           }

           subArr.forEach((item, i) => {
             let option = document.createElement("option");
             option.text = item;
             selectDir.add(option);
           });
         }
       })
        .fail(function(res) {
         console.log("ajax error occured");
         console.log("ID: " + res["ID"]);
         console.log("PW: " + res["PW"]);
         console.log("hpcc status: " + res["hpcc_status"]);
         curDir.innerHTML = "failed!"
       })
        .always(function() {
         console.log("ajax complete");
       });
      }

      getSubDir("/home/" + localStorage.getItem("hpccID") + "/");

      // Add change button effect: update the current directory and sub directories:
      let btn_change = document.querySelector("#changeDir");
      btn_change.addEventListener("click", function(e) {
        let curDir = document.querySelector("#choose-dir").value;
        getSubDir(curDir);
      })

      // Add Show foler content effect: retrieve files/folders in current folder:
      let getContent = function(_curDir) {

        let data_cur_dir = { "hpcc-id": localStorage.getItem("hpccID"),
                             "hpcc-pw": localStorage.getItem("hpccPW"),
                             "hpcc-dir": _curDir
                           };
        console.log("get Content: " + _curDir);
        $.ajax({
          url: "includes/find_dir_content.inc.php",
          method: "POST",
          data: data_cur_dir,
          dataType: "json", // To auto convert php returned json value
        }).done(function(res) {
         let hpcc_status = res["hpcc_login"],
             dir_content = res["dir_content"];
         dir_content = dir_content.split("\n").filter(function(elem) {
           if (!elem.includes("No such file or directory")) {
             return 1;
           } else {
             return 0;
           }}).join("\n");
         console.log("hpcc status: " + hpcc_status);
         if (hpcc_status == "failed") {
           curDir.innerHTML = "failed!"
         } else {
           console.log("hpcc dir content: " + dir_content);
           document.querySelector("#dirTextarea").innerHTML = dir_content;
         }
       })
        .fail(function(res) {
         console.log("ajax error occured");
         console.log("ID: " + res["ID"]);
         console.log("PW: " + res["PW"]);
         console.log("hpcc status: " + res["hpcc_status"]);
       })
        .always(function() {
         console.log("ajax complete");
       });

      }

      let btn_show_content = document.querySelector("#showContentDir");
      btn_show_content.addEventListener("click", function(e) {
        let subDirContent = document.querySelector("#dirContent");
        let subDirTextarea = document.querySelector("#dirContent textarea");
        subDirTextarea.innerHTML = "fetching files ...";
        subDirContent.style.display = "block";
        let currDir = document.querySelector("#currentDir span").innerHTML;
        getContent(currDir);
      })

      // Add Use current directory effect: put fastq/bam files into the table automatically.
      let fillTable = function(_curDir) {
        // _fastq is to indicate is fastq or bam, _r1 is to indicate if r1 or r1/r2
        let _fastq = "bam",
            _r1 = "r1";
        if (document.querySelector("#th_r1url") != null) {
          _fastq = "fastq";
        }
        if (document.querySelector("#th_r2url") != null) {
          _r1 = "r2";
        }
        let data_cur_dir = { "hpcc-id": localStorage.getItem("hpccID"),
                             "hpcc-pw": localStorage.getItem("hpccPW"),
                             "hpcc-dir": _curDir,
                             "fastq": _fastq,
                             "r1": _r1 };
        console.log("get Content: " + _curDir);
        $.ajax({
          url: "includes/find_dir_content2.inc.php",
          method: "POST",
          data: data_cur_dir,
          dataType: "json", // To auto convert php returned json value
        }).done(function(res) {
         let hpcc_status = res["hpcc_login"],
             dir_content = res["dir_content"];
         dir_content = dir_content.split("\n").filter(function(elem) {
           if (!elem.includes("No such file or directory")) {
             return 1;
           } else {
             return 0;
           }}).join("\n");
         console.log("hpcc status: " + hpcc_status);
         if (hpcc_status == "failed") {
           curDir.innerHTML = "failed!"
         } else {
           // console.log("hpcc dir content: " + dir_content);

           document.querySelector("#dirTextarea").innerHTML = "Files with .fastq.gz, .fq.gz, or .bam as suffix:\n\n" + dir_content;
           // clear the table:
           // let thArr = [...document.querySelectorAll("#data_table th")];
           $("#data_table tr").remove();

           let equals2 = function(word1, word2, mistakesAllowed) { // return true if and only if two strings differ by 1 character
             if (word1 == word2) {
               return false;
             }

             if (word1.length == word2.length) { // if word1 is as long as word 2
                for(let i = 0; i < word1.length; i++) { // go from first to last character index the words
                  if(word1[i] != word2[i]) { // if this character from word 1 does not equal the character from word 2
                    mistakesAllowed--; // reduce one mistake allowed
                    if (mistakesAllowed < 0) { // and if you have more mistakes than allowed
                    return false; // return false
                    }
                  }
                }
             } else {
               return false;
             }
             return true;
           }

           // add the table back:
           if (entry_type == "fastq") {
             if (seqType == "pair") {
               var html = '';
               html  = '<tr>';
               html += ' <th id="th_groupLabel">Group label</th>';
               html += ' <th id="th_sampleLabel">Sample label</th>';
               html += ' <th id="th_batchID">Batch</th>';
               if (entry_source == "hpcc") {
                 html += ' <th id="th_r1url">R1 file path</th>';
               } else {
                 html += ' <th id="th_r1url">R1 file URL</th>';
               }
               html += ' <th id="th_r1md5">R1 MD5</th>';
               if (entry_source == "hpcc") {
                 html += ' <th id="th_r2url">R2 file path</th>';
               } else {
                 html += ' <th id="th_r2url">R2 file URL</th>';
               }

               html += ' <th id="th_r2md5">R2 MD5</th>';
               html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
               html += '</tr>';

               let fastqArr = dir_content.split("\n");
               let excelRows = [];
               fastqArr.forEach((item, i) => {
                 if (item.match(/1.f(ast|)q.gz$/)) {
                   fastqArr.forEach((item2, j) => {
                     if (equals2(item, item2, 1)) {
                       excelRows.push({"R1 file URL": item, "R2 file URL": item2});
                     }
                   });
                 }
               });

               console.log("excelRows: " + excelRows);

               // add data row from Excel file:
               for (var i = 0; i < excelRows.length; i++) {
                 html += '<tr>';
                 html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=""></input></td>';
                 html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=""></input></td>';
                 html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=1></input></td>';
                 html += '<td><input id="tinput_r1url" class="sampleLabel" name="r1url[]" required type="text" value=' + excelRows[i]["R1 file URL"] + '></input></td>';
                 html += '<td><input id="tinput_r1md5" class="sampleLabel" name="r1md5[]" type="text" value=""></input></td>';
                 html += '<td><input id="tinput_r2url" class="sampleLabel" name="r2url[]" required type="text" value=' + excelRows[i]["R2 file URL"] + '></input></td>';
                 html += '<td><input id="tinput_r2md5" class="sampleLabel" name="r2md5[]" type="text" value=""></input></td>';

                 html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                 html += "</tr>";
               }
               count_radio = excelRows.length;
               $("#data_table").append(html);
             } else if (seqType == "single") {
               var html = '';
               html  = '<tr>';
               html += ' <th id="th_groupLabel">Group label</th>';
               html += ' <th id="th_sampleLabel">Sample label</th>';
               html += ' <th id="th_batchID">Batch</th>';
               if (entry_source == "hpcc") {
                 html += ' <th id="th_r1url">R1 file path</th>';
               } else {
                 html += ' <th id="th_r1url">R1 file URL</th>';
               }
               html += ' <th id="th_r1md5">R1 MD5</th>';
               html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
               html += '</tr>';
               // add data row from Excel file:
               let fastqArr = dir_content.split("\n");
               let excelRows = [];
               fastqArr.forEach((item, i) => {
                 if (item.match(/1.f(ast|)q.gz$/)) {
                   excelRows.push({"R1 file URL": item});
                 }
               });

               for (var i = 0; i < excelRows.length; i++) {
                 html += '<tr>';
                 html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=""></input></td>';
                 html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=""></input></td>';
                 html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=1></input></td>';
                 html += '<td><input id="tinput_r1url" class="sampleLabel" name="r1url[]" required type="text" value=' + excelRows[i]["R1 file URL"] + '></input></td>';
                 html += '<td><input id="tinput_r1md5" class="sampleLabel" name="r1md5[]" type="text" value=""></input></td>';

                 html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
                 html += "</tr>";
               }
               count_radio = excelRows.length;
               $("#data_table").append(html);
             }
           }
           else if (entry_type == "bam") {
             var html = '';
             html  = '<tr>';
             html += ' <th id="th_groupLabel">Group label</th>';
             html += ' <th id="th_sampleLabel">Sample label</th>';
             html += ' <th id="th_batchID">Batch</th>';
             html += ' <th id="th_bam">bam file URL</th>';
             html += ' <th id="th_md5">bam MD5</th>';
             html += ' <th id="th_btn"><button id="btn-add" type="button" name="add" class="data_add">ADD</button></th>';
             html += '</tr>';

             // add data row from Excel file:
             // add data row from Excel file:
             let fastqArr = dir_content.split("\n");
             let excelRows = [];
             fastqArr.forEach((item, i) => {
               if (item.match(/.bam$/)) {
                 excelRows.push({"Data URL": item});
               }
             });
             for (var i = 0; i < excelRows.length; i++) {
              html += '<tr>';
              html += '<td><input id="tinput_groupLabel" class="groupLabel" name="groupLabel[]" required type="text" value=""></input></td>';
              html += '<td><input id="tinput_sampleLabel" class="sampleLabel" name="sampleLabel[]" required type="text" value=""></input></td>';
              html += '<td><input id="tinput_batchID" class="batchID" name="batchID[]" required value=1></input></td>';
              html += '<td><input id="tinput_bam" class="sampleLabel" name="bamurl[]" required type="text" value=' + excelRows[i]["Data URL"] + '></input></td>';
              html += '<td><input id="tinput_md5" class="sampleLabel" name="bammd5[]" type="text" value=""></input></td>';

              html += '<td><button id="tinput_btn" type="button" class="data_remove">DELETE</button></td>';
              html += "</tr>";
             }
             count_radio = excelRows.length;
             $("#data_table").append(html);
           }

         }
       })
        .fail(function(res) {
         console.log("ajax error occured");
         console.log("ID: " + res["ID"]);
         console.log("PW: " + res["PW"]);
         console.log("hpcc status: " + res["hpcc_status"]);
       })
        .always(function() {
         console.log("ajax complete");
       });
      }

      let btn_use_this = document.querySelector("#useDir");
      btn_use_this.addEventListener("click", function(e) {
        let subDirContent = document.querySelector("#dirContent");
        let subDirTextarea = document.querySelector("#dirContent textarea");
        subDirTextarea.innerHTML = "fetching fastq/bam files ...";
        subDirContent.style.display = "block";
        let currDir = document.querySelector("#currentDir span").innerHTML;
        fillTable(currDir);
      })
    </script>
  </html>
