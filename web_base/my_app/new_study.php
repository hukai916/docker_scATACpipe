<?php
session_start();
// echo $_SESSION['geo'];
// echo "\nDONE";
// foreach($_POST as $k=>$v) {
//   echo $k." --> ".$v."<br>";
// }
// exit();

// if (isset($_POST["entrySource"])) {
//   $_SESSION['entrySource'] = $_POST["entrySource"];
//   echo "entrySource: ".$_SESSION["entrySource"]."<br>";
// }

if (isset($_POST["entrySource"])) {
  $_SESSION["entrySource"] = $_POST["entrySource"];
}

// echo "entrySource: ".$_SESSION["entrySource"]."<br>";

if (isset($_POST["study_space"])) {
  $_SESSION["studySpace"] = $_POST["study_space"];
} else if (!isset($_GET['goback'])) {
  $_SESSION["studySpace"] = "default";
}

if (isset($_POST["hpcc_id"])) {
  $_SESSION["hpccID"] = $_POST["hpcc_id"];
} else if (!isset($_GET["goback"])) {
  $_SESSION["hpccID"] = "default";
}

if (isset($_POST["hpcc_pw"])) {
  $_SESSION["hpccPW"] = $_POST["hpcc_pw"];
} else if (!isset($_GET["goback"])) {
  $_SESSION["hpccPW"] = "default";
}

if (!isset($_POST['create_new_button']) & isset($_SESSION['study_name']) & (!isset($_GET['goback']))) {
  header("Location: index.php?error=no_newstudy");
  exit();
}
else if ((!isset($_GET['goback']))) {
  require "header.php";
  unset($_SESSION['study_name']);
  unset($_SESSION['fastq_number']);
  unset($_SESSION['user_genome']);
  unset($_SESSION['paired_end']);
  unset($_SESSION['strandness']);
  // unset($_SESSION['analysis_selected']);
} else {
  require "header.php";
  // if (isset($_POST["newStudyName"])) {
  //   $_SESSION['study_name'] = $_POST["newStudyName"];
  // };
  // if (isset($_POST["user_genome"])) {
  //   $_SESSION['user_genome'] = $_POST["user_genome"];
  // };
  // if (isset($_POST["newPairedEnd"])) {
  //   $_SESSION['paired_end']  = $_POST["newPairedEnd"];
  // };
  // if (isset($_POST["newStrandness"])) {
  //   $_SESSION['strandness']  = $_POST["newStrandness"];
  // };
  // if (isset($_POST["newMODE"])) {
  //   $_SESSION['mode']  = $_POST["newMODE"];
  // };
  // if (isset($_POST["newNPLOTS"])) {
  //   $_SESSION['nplots']  = $_POST["newNPLOTS"];
  // };
  // if ($_SESSION["entrySource"] == "geo") {
  //   if (isset($_POST["newGEO"])) {
  //     $_SESSION['geo'] = $_POST["newGEO"];
  //   }
  // }

}

 ?>
 <link rel="stylesheet" href="CSS/style_newStudy_dropbox.css"></script>

 <div id='main-div'>
   <!-- <form action="includes/logout.inc.php" method="post" id="form1">
     <button id="btn-logout" name="submit-logout">Logout</button>
   </form> -->

   <h1>Create A New Study</h1>
   <div class="wrapper">
     <?php
        // foreach($_SESSION as $k=>$v) {
        //   echo $k." -> ".$v."<br>";
        // }
       if ($_SESSION["entry_type"] == "bam") {
         echo '<form class="" action="new_sample.php" method="post" id="form2" enctype="multipart/form-data">';
       } else if ($_SESSION["entry_type"] == "fastq") {
         if ($_SESSION["entrySource"] == "dropbox") {
           echo '<form class="" action="new_sample.php" method="post" id="form2" enctype="multipart/form-data">';
         } else if ($_SESSION["entrySource"] == "geo") {
           echo '<form class="" action="new_sample_geo.php" method="post" id="form2" enctype="multipart/form-data">';
         } else if ($_SESSION["entrySource"] == "hpcc") {
           echo '<form class="" action="new_sample.php" method="post" id="form2" enctype="multipart/form-data">';
         }
       }
      ?>
       <div class="newStudyInput">
         <p>Study name</p>
         <?php
            if (isset($_SESSION["study_name"])) {
              echo '<input type="text" name="newStudyName" placeholder="Enter a name" required value='.$_SESSION['study_name'].'>';
            } else {
              echo '<input type="text" name="newStudyName" placeholder="Enter a name" required>';
            }
          ?>
         <!-- <input type="text" name="newStudyName" placeholder="Enter a name" required> -->
       </div>

       <div class="newStudyInput">
         <p>Reference genome<a class="a-questions" href="about.php#avail-genomes" target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>
           <select id="select-genome" name="user_genome">
             <?php
              if (isset($_SESSION["user_genome"])) {
                $valueArr   = ["homo_sapiens", "mus_musculus", "saccharomyces_cerevisiae", "caenorhabditis_elegans", "drosophila_melanogaster", "danio_rerio", "glycine_max"];
                $displayArr = ["Homo sapiens", "Mus musculus", "Saccharomyces cerevisiae", "Caenorhabditis elegans", "Drosophila melanogaster", "Danio rerio", "Glycine max"];
                foreach($valueArr as $k=>$v) {
                  if ($v == $_SESSION["user_genome"]) {
                    echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                  } else {
                    echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                  }
                }
              } else {
                  echo '<option value="homo_sapiens" selected><i>Homo sapiens</i></option>';
                  echo '<option value="mus_musculus"><i>Mus musculus</i></option>';
                  echo '<option value="saccharomyces_cerevisiae"><i>Saccharomyces cerevisiae</i></option>';
                  echo '<option value="caenorhabditis_elegans"><i>Caenorhabditis elegans</i></option>';
                  echo '<option value="drosophila_melanogaster"><i>Drosophila melanogaster</i></option>';
                  echo '<option value="danio_rerio"><i>Danio rerio</i></option>';
                  echo '<option value="glycine_max"><i>Glycine max</i></option>';
              }
              ?>
           </select>
       </div>

       <div class="newStudyInput">
         <p>Analysis</p>
          <div id="newAnalysis_wrapper">
           <div class="div-analysis">
             <input class="input-analysis div-analysis_1" type="checkbox" name="newAnalysis[]" value="analysis_1" checked onclick="return false;">Differential Gene Expression Analysis (DGE)
           </div>

           <div class="div-analysis">
             <input class="input-analysis div-analysis_3" id="input-DAS" type="checkbox" name="newAnalysis[]" value="analysis_3">Differential Alternative Splicing Analysis (DAS)
           </div>

           <div id="div-DTE" class="div-analysis">
             <input class="input-analysis div-analysis_2" id="input-DTE" type="checkbox" name="newAnalysis[]" value="analysis_2">Differential Transposable Element Analysis (DTE)
           </div>

           <div id="div-DEU" class="div-analysis">
             <!-- making DEXseq unavailable since it took too long to finish -->
             <input class="input-analysis div-analysis_4" id="input-DEU" style="pointer-events: none;" type="checkbox" name="newAnalysis[]" value="analysis_4">Differential Exon Usage Analysis (DEU) <span style = "color: red">(under optimization)</span>
           </div>

           <div class="div-analysis">
             <input class="input-analysis div-analysis_5" id="input-ASE" type="checkbox" name="newAnalysis[]" value="analysis_5">Allele Specific Expression Quantification (ASE)
           </div>

           <div id="div-GSEA" class="div-analysis">
             <input class="input-analysis div-analysis_6" id="input-gsea" type="checkbox" name="newAnalysis[]" value="analysis_6">Gene Set Enrichment Analysis (GSEA)
           </div>

           <div id="div-assembly" class="div-analysis">
             <input class="input-analysis div-analysis_7" id="input-assembly" type="checkbox" name="newAnalysis[]" value="analysis_7">Assembly Analysis (Assembly)
           </div>
          </div>
           <!-- <label>analysis_1</label> -->
           <!-- <input class="input-analysis" type="checkbox" name="newAnalysis" value="analysis_2">analysis_2<br>
           <input class="input-analysis" type="checkbox" name="newAnalysis" value="analysis_3">analysis_3<br> -->
       </div>


        <!-- Number of fastq.gz: <input type="text" name="newStudyFastq" placeholder="Enter a number" required><br> -->
        <!-- Seems redundant:
        Number of group: <input type="text" name="newStudyGroup" placeholder="Enter a number"><br>
        -->
       <div class="newStudyInput" id="seqtype">
         <p>Sequencing type</p>
           <select name="newPairedEnd">
             <?php
                if (isset($_SESSION["paired_end"])) {
                  $valueArr = ["pair", "single"];
                  $displayArr = ["Paired end", "Single end"];
                  foreach($valueArr as $k=>$v) {
                    if ($v == $_SESSION["paired_end"]) {
                      echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                    } else {
                      echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                    }
                  }
                } else {
                  echo '<option value="pair" selected><i>Paired end</i></option>';
                  echo '<option value="single"><i>Single end</i></option>';
                }
              ?>
           </select>
       </div>

       <div class="newStudyInput" id="exonOnly">
         <p>Exon or intron (under development)</p>
           <select name="newExonOnly">
             <?php
                if (isset($_SESSION["exon_only"])) {
                  $valueArr = ["both", "exon"];
                  $displayArr = ["Both exon and intron", "Exon only"];
                  foreach($valueArr as $k=>$v) {
                    if ($v == $_SESSION["exon_only"]) {
                      echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                    } else {
                      echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                    }
                  }
                } else {
                  echo '<option value="exon" selected><i>Exon only</i></option>';
                  echo '<option value="both"><i>Both exon and intron</i></option>';
                }
              ?>
           </select>
       </div>

       <div class="newStudyInput">
         <p>Library strandness<a class="a-questions" href="https://littlebitofdata.com/en/2017/08/strandness_in_rnaseq/ " target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>
           <select name="newStrandness">
              <?php
                if (isset($_SESSION["strandness"])) {
                  $valueArr = [9, 0, 1, 2];
                  $displayArr = ["auto-detection", "-unstranded", "-stranded", "-reversely stranded"];
                  foreach($valueArr as $k=>$v) {
                    if ($v == $_SESSION["strandness"]) {
                      echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                    } else {
                      echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                    }
                  }
                } else {
                  echo '<option value=9 selected><i>auto-detection</i></option>';
                  echo '<option value=0><i>-unstranded</i></option>';
                  echo '<option value=1><i>-stranded</i></option>';
                  echo '<option value=2><i>-reversely stranded</i></option>';
                }
               ?>

           </select><br>
       </div>

       <div class="newStudyInput">
         <p>Include only uniquely mapped reads<a class="a-questions" href="includes/mode.html" target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>
           <select name="newMODE">
             <?php
               if (isset($_SESSION["mode"])) {
                 $valueArr = ["strict", "liberal"];
                 $displayArr = ["Yes", "No"];
                 foreach($valueArr as $k=>$v) {
                   if ($v == $_SESSION["mode"]) {
                     echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                   } else {
                     echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                   }
                 }
               } else {
                 echo '<option value="strict" selected><i>Yes</i></option>';
                 echo '<option value="liberal"><i>No</i></option>';
               }
             ?>
           </select><br>
         </div>


       <?php
       if ($_SESSION["entrySource"] == "geo") {
         echo '<script> var _entry = "geo"</script>';
         echo '<div class="newStudyInput">';
         echo '   <p>Enter GEO accession number(s) separated by comma <a href="https://www.ncbi.nlm.nih.gov/geo/info/overview.html" target="_blank"><img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>';
         if (isset($_SESSION["geo"])) {
           echo '   <input type="text" name="newGEO" placeholder="e.g. GSE155550, GSE155551 (separate by comma if more than one)" required value='.'"'.$_SESSION["geo"].'"'.'>';
         } else {
           echo '   <input type="text" name="newGEO" placeholder="e.g. GSE155550, GSE155551 (separate by comma if more than one)" required>';
         }
         echo '</div>'; }
        ?>

        <div id="newStudyInput-gsea" class="newStudyInput">
          <p>Please specify the number of top gene sets to be plotted<a class="a-questions" href="includes/nplots.html" target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>
          <?php
             if (isset($_SESSION["nplots"])) {
               echo '<input type="number" name="newNPLOTS" max="3000" required value='.$_SESSION['nplots'].'>';
             } else {
               echo '<input type="number" name="newNPLOTS" max="3000" value="100" required>';
             }
           ?>

          <p style="padding-top: 15px;">Please choose the GSEA db<a class="a-questions" href="about.php#gsea-note" target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>

           <div id="newGSEAdb_wrapper">
            <div class="div-analysis" id="div-gsea-default">
              <input type="checkbox" class="gsea-checkbox" name="newGSEA[]" value="default" id="gsea-default" checked>MSigDB (default gene sets)
            </div>

            <div class="div-analysis" id="div-gsea-choose">
              <input id="choose-gsea" type="checkbox" class="gsea-checkbox" name="newGSEA[]" value="upload" id="gsea-upload">Upload db (You can download dbs from <a href="https://mccb.umassmed.edu/msigdbr" target="_blank">here</a>.)
            </div>

            <div class="div-analysis" id="div-gsea-upload">
              <input id="input-gsea-upload" style="width: 88% !important; background-color: white; margin-top: 10px;" type="file" name="newGSEAdbUpload">
            </div>
           </div>
        </div>

        <!-- <div id="newStudyInput-gsea" class="newStudyInput">
          <p>Please select the GSEA db<a class="a-questions" href="includes/#" target="_blank"> <img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>

          <select class="" name="">
            <option value="">Default</option>
            <option value="">Upload</option>
          </select>

          <?php
             // if (isset($_SESSION["gsea_default"])) {
             //   echo '<input type="number" name="newGSEA_default" required value='.$_SESSION['gsea_default'].'>';
             // } else {
             //   echo '<input type="number" name="newNPLOTS" value="100" required>';
             // }
           ?>
        </div> -->



        <!-- <div class="newStudyInput"> -->
          <!-- <p>Select a VCF file (applicable only for ASE): or <a href="#">upload VCF</a> (developing)></p> -->
            <!-- <select name="newVCF"> -->
              <?php
                // if (isset($_SESSION["vcf"])) {
                //   $valueArr = ["Not_specified", "BALB_cJ"];
                //   $displayArr = ["None", "BALB_cJ"];
                //   foreach($valueArr as $k=>$v) {
                //     if ($v == $_SESSION["vcf"]) {
                //       echo '<option value="'.$v.'" selected><i>'.$displayArr[$k].'</i></option>';
                //     } else {
                //       echo '<option value="'.$v.'"><i>'.$displayArr[$k].'</i></option>';
                //     }
                //   }
                // } else {
                //   echo '<option value="Not_specified" selected><i>None</i></option>';
                //   echo '<option value="BALB_cJ"><i>BALB_cJ</i></option>';
                // }
              ?>
            <!-- </select><br>
          </div> -->

          <div id="newStudyInput-ASE" class="newStudyInput">
            <p>Optionally upload a VCF file (applicable only for ASE): <!--or <a href="#">upload VCF</a> (developing)--></p>
              <!-- <form class="" action="new_study.php?vcf-upload=yes" method="post", enctype="multipart/form-data" id="form3"> -->
                <input id="vcf-file" type="file" name="newVCF">
                <!-- <button type="submit" id="vcf-btn" value="Upload">Upload</button> -->
              <!-- </form> -->
          </div>

       <section style="text-align: center; padding-bottom: 30px;">
         <div class="div_btns" style="display: inline;">
           <button style="width: 120px; height: 40px; font-size: 18px;" type="submit" name="submit_new_study">Submit</button>
         </div>

         <div class="div_btns" style="display: inline;">
           <button style="width: 120px; height: 40px; font-size: 18px;" type="button" onclick = "
           let thisform = document.querySelector('#form2');
           let _analysis = document.querySelectorAll('.input-analysis');
           let _gsea_default = document.querySelector('#gsea-default');
           let _gsea_upload = document.querySelector('#choose-gsea');
           _gsea_default.checked = true;
           _gsea_upload.checked = false; // disable upload gsea db option.

           for (let item of _analysis) {
             item.checked = true;
             console.log(item);
           }
            thisform.newStudyName.value = 'Example_study1';
            thisform.user_genome.value = 'mus_musculus';
            thisform.newPairedEnd.value = 'pair';
            thisform.newExonOnly.value = 'both';
            thisform.newStrandness.value = 9;
            thisform.newMODE.value = 'strict';
            thisform.newNPLOTS.value = 100
            <!-- this.form.newVCF.value = 'Not_specified' -->
            <?php
              if ($_SESSION["entrySource"] == "geo") {
                echo ";thisform.newGEO.value = 'GSE155550'";
              }
              if ($_SESSION["entry_type"] == "bam") {
                echo ";_analysis[2].checked = false"; // _analysis[2] refers to TE analysis. This is hard coded for this specific example.
              }
                echo ";_analysis[3].checked = false"; // disable ASE analysis (_analysis[4]) since it requires customized VCF file.
                echo ";_analysis[4].checked = false"; // disable DEX analysis (_analysis[3]) since it takes forever and user can still use rMATS.
                echo ";_analysis[6].checked = false"; // disable Assembly Analysis by default.
            ?>;
            if ($(document).ready()) {
              changeAnalysis();
            }
            ">Example 1</button>
         </div>
       </section>
       </div>

      </form>
   </div>

<!-- Add in JS dynamic change div effect for selected genome: -->
  <?php
    echo '<script> var _entry_type = "'.$_SESSION["entry_type"].'";</script>';
    // echo "TEST: ".$_SESSION["entrySource"];
    // // exit();
   ?>
   <script>
    const changeGenome = function() {
      let genome;
      console.log(this);
      if (!(this === document.getElementById("select-genome"))) {
        genome = document.getElementById("select-genome").value;
      } else {
        genome = this.value;
      }

      // let genome = this.value;
      console.log(this);

      // DTE (analysis_2) supported genomes:
      // Hide TE if selecting yeast genome:
      let arrDTE = ["homo_sapiens", "mus_musculus", "drosophila_melanogaster", "danio_rerio"];
      if (arrDTE.includes(genome) && (_entry_type == "fastq")) {
        document.getElementById("div-DTE").style.display = "block";
      } else {
        document.getElementById("div-DTE").style.display = "none";
        document.getElementById("input-DTE").checked = false;
      }

      // GESA (analysis_6) supported genomes:
      // let arrGSEA = ["homo_sapiens", "mus_musculus"];
      let arrGSEA = ["homo_sapiens", "mus_musculus", "saccharomyces_cerevisiae", "caenorhabditis_elegans", "drosophila_melanogaster", "danio_rerio", "glycine_max"];
      if (arrGSEA.includes(genome)) {
        document.getElementById("div-GSEA").style.display = "block";
      } else {
        document.getElementById("div-GSEA").style.display = "block";
        // document.getElementById("input-gsea").checked = false;
      }
    }

    // if (document.readyState === "complete" || document.readyState === "interactive") {
    if ($(document).ready()) {
      changeGenome();
    }

    document.getElementById("select-genome").addEventListener("change", changeGenome);
   </script>

<!-- Add in JS dynamic change div effect for selected analysis: -->
   <script>
    const changeAnalysis = function() {
       if (document.getElementById("input-gsea").checked === true) {
         document.getElementById("newStudyInput-gsea").style.display = "block";
         if ((document.getElementById("gsea-default").checked == false) & (document.getElementById("choose-gsea").checked == false)) {
           document.getElementById("gsea-default").checked = true;
         }
         // set to upload db for non human and non mouse genomes:
         // let pick_genome = document.querySelector("#select-genome");
         // let defaultGenome = ["homo_sapiens", "mus_musculus"];
         // if (defaultGenome.includes(pick_genome.value)) {
         //
         // };

       } else {
         document.getElementById("newStudyInput-gsea").style.display = "none";
         document.getElementById("gsea-default").checked = false;
         document.getElementById("choose-gsea").checked = false;
       }

       if (document.getElementById("input-ASE").checked === true) {
         document.getElementById("newStudyInput-ASE").style.display = "block";
         document.getElementById("vcf-file").required = true;
       } else {
         document.getElementById("newStudyInput-ASE").style.display = "none";
         document.getElementById("vcf-file").required = false;
       }

       // Below is to hide default db for non human and non mouse genome:
       let pickedGenome = document.querySelector("#select-genome");
       // let defaultGenome = ["homo_sapiens", "mus_musculus"];
       let defaultGenome = ["homo_sapiens", "mus_musculus", "saccharomyces_cerevisiae", "caenorhabditis_elegans", "drosophila_melanogaster", "danio_rerio", "glycine_max"];
       if (!defaultGenome.includes(pickedGenome.value)) {
         // hide default db:
         document.querySelector("#div-gsea-default").style.display = "none";
         document.querySelector("#gsea-default").checked = false;
         // document.querySelector("#choose-gsea").checked = true;
       } else {
         document.querySelector("#div-gsea-default").style.display = "block";
         // document.querySelector("#gsea-default").checked = true;
         // document.querySelector("#gsea-default").checked = false;
       }

       // Below is for customized gsea db:
       if (document.getElementById("choose-gsea").checked === true) {
         document.getElementById("div-gsea-upload").style.display = "block";
         document.getElementById("input-gsea-upload").required = true;
       } else {
         document.getElementById("div-gsea-upload").style.display = "none";
         document.getElementById("input-gsea-upload").required = false;
       }

     }

// Add GSEA as default for human and mouse:
    const defaultGSEA = function() {
      if (["homo_sapiens", "mus_musculus"].includes(document.querySelector("#select-genome").value)) {
        document.querySelector("#input-gsea").checked = true;
        document.getElementById("newStudyInput-gsea").style.display = "block";
        if ((document.getElementById("gsea-default").checked == false) & (document.getElementById("choose-gsea").checked == false)) {
          document.getElementById("gsea-default").checked = true;
        }
      } else {
        document.querySelector("#input-gsea").checked = false;
        document.getElementById("newStudyInput-gsea").style.display = "none";
      }
    }

    if ($(document).ready()) {
      changeAnalysis();
      defaultGSEA();
    }


// Update analysis divs each time the analysis checkbox is changed
    let tem = document.querySelectorAll(".input-analysis");
    for (let item of tem) {
      item.addEventListener("change", changeAnalysis);
    }
// Also update the analysis divs each time the genome is changed
    let tem_genome = document.querySelector("#select-genome");
    tem_genome.addEventListener("change", changeAnalysis);
    tem_genome.addEventListener("change", defaultGSEA);

    const changeGSEA = function() {
      let checked = $(".gsea-checkbox:checked").length;
      if (!checked) {
        alert("You must check at least one GSEA db!");
        let pickedGenome = document.querySelector("#select-genome");
        let defaultGenome = ["homo_sapiens", "mus_musculus"];
        if (defaultGenome.includes(pickedGenome.value)) {
          document.querySelector("#gsea-default").checked = "true";
        } else {
          document.querySelector("#choose-gsea").checked = "true";
        }

        return false;
      }
    }

    let tem2 = document.querySelectorAll(".gsea-checkbox");
    for (let item of tem2) {
      item.addEventListener("change", changeGSEA);
      item.addEventListener("change", changeAnalysis);
    }

   </script>

<!-- If goback, dynamically hide/show previously selected analysis -->
  <!-- <script src="js/css.escape.js"></script> -->
  <script>
    <?php
      if (isset($_SESSION["analysis_selected"])) {
        $js_array = json_encode($_SESSION["analysis_selected"]);
        echo "let arrAnalysis = ".$js_array.";\n";
      } else {
        echo "let arrAnalysis = [];\n";
      }

      if (isset($_SESSION["gsea_selected"])) {
        $js_array = json_encode($_SESSION["gsea_selected"]);
        echo "let arrGSEA = ".$js_array.";\n";
      } else {
        echo "let arrGSEA = [];\n";
      }
     ?>

     for (let item of arrAnalysis) {
       if (item == "analysis_1") {
         document.querySelector(".div-analysis_1").checked = true;
       } else if (item == "analysis_2") {
         document.querySelector(".div-analysis_2").checked = true;
       } else if (item == "analysis_3") {
         document.querySelector(".div-analysis_3").checked = true;
       } else if (item == "analysis_4") {
         document.querySelector(".div-analysis_4").checked = true;
       } else if (item == "analysis_5") {
         document.querySelector(".div-analysis_5").checked = true;
       } else if (item == "analysis_6") {
         document.querySelector(".div-analysis_6").checked = true;
       } else if (item == "analysis_7") {
         document.querySelector(".div-analysis_7").checked = true;
       }
     }

     for (let item of arrGSEA) {
       document.querySelector("#gsea-default").checked = false;
     }

     for (let item of arrGSEA) {
       if (item == "default") {
         document.querySelector("#gsea-default").checked = true;
       }
       if (item == "upload") {
         document.querySelector("#choose-gsea").checked = true;
       }
     }

     //  if (gseaDefault === "yes") {
     //    document.querySelector("#gsea-default").checked = true;
     //  } else {
     //    document.querySelector("#gsea-default").checked = false;
     //  }
     //
     //  if (gseaUpload === "yes") {
     //    document.querySelector("#choose-gsea").checked = true;
     //  } else {
     //    document.querySelector("#choose-gsea").checked = false;
     //  }

     changeAnalysis();
  </script>

<!-- Hide seqtype for GEO -->
  <script>
    if (!(typeof _entry == "undefined")) {
      if (_entry == "geo") {
        document.querySelector('#seqtype').style.display = "none";
      }
    }
  </script>

<!-- Use Ajax to check if at least DGE is selected and if GSEA is selected, at least default or upload should be specified -->
  <script>
  $("#form2").on("submit", function(event) {
    var e = event; //// Must be here, otherwise the scope of e won't reach callback of ajax.
    var form = this; // make the scope of this form global so that ajax can access.
    var form_data = $(this).serialize();

    $.ajax({
      async: false, //// Must be here
      url: "includes/check_study.inc.php",
      method: "POST",
      data: form_data,
      success: function(res) {
        let msg = "";
        if (res.includes("error1 ")) {
          msg = msg + "ERROR: at least DGE should be selected!\n";
        }
        if (res.includes("error2 ")) {
          msg = msg + "ERROR: if selecting GSEA, must also select at least one db!\n";
        }
        if (msg.length > 5) {
          e.preventDefault();
          alert(msg);
        }
      }
    })
  })
  </script>


 </div>

 <?php include("footer.html"); ?>
