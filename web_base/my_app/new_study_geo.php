<?php
session_start();
if (!isset($_POST['create_new_button']) & isset($_SESSION['study_name'])) {
  header("Location: index.php?error=no_newstudy");
  exit();
}
else {
  require "header.php";
  unset($_SESSION['study_name']);
  unset($_SESSION['fastq_number']);
  unset($_SESSION['user_genome']);
  unset($_SESSION['paired_end']);
  unset($_SESSION['strandness']);
  // unset($_SESSION['analysis_selected']);
}
 ?>
 <link rel="stylesheet" href="CSS/style_newStudy_dropbox.css"></script>

 <div id='main-div'>
   <form action="includes/logout.inc.php" method="post">
     <button id="btn-logout" name="submit-logout">Logout</button>
   </form>

   <h1>Create New Study</h1>
   <div class="wrapper">
     <?php
       // foreach($_SESSION as $k=>$v) {
       //   echo $k." -> ".$v."\n";
       // }
       // exit();
       if ($_SESSION["entry_type"] == "bam") {
         echo '<form class="" action="new_sample_bam.php" method="post">';
       } else if ($_SESSION["entry_type"] == "fastq") {
         echo '<form class="" action="new_sample_geo.php" method="post">';
       }
      ?>
       <div class="newStudyInput">
         <p>Enter study name:</p>
         <input type="text" name="newStudyName" placeholder="Enter a name" required>
       </div>

       <div class="newStudyInput">
         <p>Choose genome:</p>
           <select id="select-genome" name="user_genome">
             <option value="homo_sapiens" selected><i>Homo sapiens</i></option>
             <option value="mus_musculus"><i>Mus musculus</i></option>
             <!-- <option value="caenorhabditis_elegans"><i>Caenorhabditis elegans</i></option> -->
             <option value="saccharomyces_cerevisiae"><i>Saccharomyces cerevisiae</i></option>
           </select>
       </div>

        <!-- Number of fastq.gz: <input type="text" name="newStudyFastq" placeholder="Enter a number" required><br> -->
        <!-- Seems redundant:
        Number of group: <input type="text" name="newStudyGroup" placeholder="Enter a number"><br>
        -->
       <div class="newStudyInput">
         <p>Specify sequencing type:</p>
           <select name="newPairedEnd">
             <option value='pair' selected><i>Paired end</i></option>
             <option value='single'><i>Single end</i></option>
           </select>
       </div>

       <div class="newStudyInput">
         <p>Specify strandness:</p>
           <select name="newStrandness">
               <option value=9 selected><i>Auto</i></option>
               <option value=0><i>Unstranded</i></option>
               <option value=1><i>Positive strand</i></option>
               <option value=2><i>Negative strand</i></option>
           </select><br>
       </div>

       <div class="newStudyInput">
         <p>Enter GEO accession number:</p>
         <input type="text" name="newGEO" placeholder="Enter GEO ID" required>
       </div>

       <!-- <div id="div_selectAnalysis" class="newStudyInput">
         <p>Choose analysis to perform:<br>(You can select more than one.)</p>
           <select id="select-analysis" name="newAnalysis[]" multiple>
             <option value='analysis_1' selected><i>DEG analysis with DESeq2</i></option>
             <option value='analysis_2'><i>GSEA</i></option>
             <option value='analysis_3'><i>Alternative splicing analysis</i></option>
           </select>
       </div> -->

       <div class="div_btns">
         <button type="submit" name="submit_new_study">Submit</button>
         <button type="button" onclick = "
          this.form.newStudyName.value = 'Example_study1';
          this.form.user_genome.value = 'mus_musculus';
          this.form.newPairedEnd.value = 'pair';
          this.form.newStrandness.value = 9;
          this.form.newGEO.value = 'GSE155550'">Example 1</button>
       </div>

      </form>
   </div>

 </div>

 <?php include("footer.html"); ?>
