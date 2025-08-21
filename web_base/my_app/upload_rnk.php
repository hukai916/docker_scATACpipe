<?php
// Uploaded tmp files must be moved to mounted hpcc folder here before using "php process_rnk.php" for further process.
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();
$_app  = $_SERVER["PHP_SELF"];
$_app  = implode("/", array_slice(explode("/", $_app), 1, 1));
if (empty($_app)) {
  $_app  = "OneStopRNAseq";
}
$_resultFolder = "OneStopRNAseqRes";

//// Prepare variables:
$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyz';
$unique = substr(str_shuffle($permitted_chars), 0, 20);
$time = date("h.i.s-m.d.Y");
$web_prefix = "/var/www/html/$_resultFolder/gsea/";
$hpc_prefix = "/pi/hira.goel-umw/Kai/OneStopRNAseq/gsea/";


// Note that /project/umw_hira_goel/Kai/OneStopRNAseq is mounted to /var/www/html/OneStopRNAseqRes and the latter has de and gsea folders.

// $study_folder = $prefix."study_".$time."_".$unique;
$study_folder = "study_".$time."_".$unique;
$raw_data_folder = $study_folder."/meta";
$user_genome = $_POST["user-genome"];

// echo "uploaded file: ".$_FILES["rnk"]["tmp_name"]."<br>";

// foreach($_FILES["rnk"] as $k=>$v) {
//   echo $k." -> ".$v."<br>";
// }
// exit();

//// Upload data to mounted hpcc folder:
/// !! There are 2 ways to save tmp uploaded files to hpcc:
///      method1: log into hpcc with SSH2; this way php chmod won't work, we can use ssh commands to create and chmod there; (uploads folder)
///      method2: mount folder with uid 70 (so that we can use php chmod directly on php created folders.) Reference: https://macosx.com/threads/give-apache-write-permissions-on-mounted-share.292847/
/// !! Use method2 here (upload2 folder). Also note that must use absolute path.
/// Note that operations on mounted files can be very slow depending on the net connection. Better move those jobs to background php script.
mkdir($web_prefix.$study_folder, 0777);
chmod($web_prefix.$study_folder, 0777);
mkdir($web_prefix.$raw_data_folder, 0777);
chmod($web_prefix.$raw_data_folder, 0777);

mkdir($web_prefix.$study_folder."/meta", 0777);
chmod($web_prefix.$study_folder."/meta", 0777);
// $temFile = fopen($web_prefix.$study_folder."/meta/name1.rnk", "w");
// fclose($temFile);
// echo $web_prefix.$study_folder."/meta/name1.rnk"."<br>";

//// Protect the study folder by creating an index.php file:
$index_file = fopen($web_prefix.$study_folder."/index.php", "w");

if ($_POST["input_file_type"] == "txt") {
  $res_link   = "https://mccb.umassmed.edu/$_resultFolder/gsea/$study_folder/gsea/name1.rnk.txt";
} else if ($_POST["input_file_type"] == "xlsx") {
  $res_link   = "https://mccb.umassmed.edu/$_resultFolder/gsea/$study_folder/gsea/name1.rnk.xlsx";
}

// $job_status = shell_exec("cat ".$web_prefix.$study_folder."/log.snakemake.txt | grep %");

$content    = '
<?php
  ini_set("display_errors", 1);
  ini_set("display_startup_errors", 1);
  // error_reporting(E_ALL);
  $job_status = shell_exec("cat '.$web_prefix.$study_folder.'/log.snakemake.txt | grep %");
  $job_status = preg_replace("/done/", "done<br>", $job_status);
  if (isset($_GET["uid"])) {
    if ($_GET["uid"] == "'.$unique.'") {
      if (file_exists(".finished")) {
          header("Location: '.$res_link.'");
          exit();
      }
      else {
        echo "Your job is still running, please check later ...<br><br>";
        echo "Below is Snakemake job status<br>";
        echo "Snakemake job started ...<br>";
        echo "(0%) done<br>";
        echo $job_status;
      }
    }
  } else {
    echo "<h1>Sorry, you do not have permission!</h1>";
  }
?>';
fwrite($index_file, $content);
fclose($index_file);
// // Move tmp file to study_folder: this step is slow even the file size is only 500kb. need to use a separate script to upload in background, maybe with rclone command?
// if (!(move_uploaded_file($_FILES["rnk"]["tmp_name"], $web_prefix.$raw_data_folder."/name2.rnk"))) { // Here, must use full path!
//   echo "<br>ERROR: DATA NOT UPLOADED!<br>";
//   exit();
//   // echo "ERROR: ".$_FILES["rnk"]["error"];
// }

// echo "Start mv: ".microtime(true)."<br>";
// if (!(move_uploaded_file($_FILES["rnk"]["tmp_name"], $_FILES["rnk"]["tmp_name"]))) { // Here, must use full path! This step is very fast no matter how big the file is. confirmed.
//   echo "<br>ERROR: DATA NOT UPLOADED!<br>";
//   exit();
// }

// Save file to a tmp folder that I have full access to: don't forget to chmod to hosts and tmp_gsea folder.
// echo "Start mv: ".microtime(true)."<br>";
$temFile = "/var/www/html/$_app/tmp/gsea/".basename($_FILES["rnk"]["tmp_name"])."_".$_POST["input_file_type"];
if (!(move_uploaded_file($_FILES["rnk"]["tmp_name"], $temFile))) { // Here, must use full path! This step is very fast no matter how big the file is. confirmed.
  echo "<br>ERROR: DATA NOT UPLOADED!<br>";
  exit();
}

// save user supplied gsea if provided:
if (isset($_POST["newGSEA-custom"])) {
  $temDB = "/var/www/html/OneStopRNAseq/tmp/gsea/".basename($_FILES["newGSEAdbUpload"]["name"]);
  if (!(move_uploaded_file($_FILES["newGSEAdbUpload"]["tmp_name"], $temDB))) {
    echo "<br>ERROR: user GSEA DB file NOT UPLOADED!<br>";
    exit();
  }
}

if (!($_POST["email"] == "")) {
  $email = $_POST["email"];
} else {
  $email = "NA";
}

chmod($temFile, 0777);
// $cmd_gsea_db = "ln -s /home/kh45w/umw_mccb/OneStopRNAseq/kai/product_11302020/envs/gsea_db ".$web_prefix.$study_folder."/meta/";
// shell_exec($cmd_gsea_db);

$gsea = "no";
$gsea_nplot = "no";
$gsea_db = "no";
$gsea_custom = "no";

if (isset($_POST["gseaSelect"])) {
  $gsea = "yes";
}
if (isset($_POST["newNPLOTS"])) {
  $gsea_nplot = $_POST["newNPLOTS"];
}
if (isset($_POST["newGSEA-default"])) {
  $gsea_db = "yes";
}
if (isset($_POST["newGSEA-custom"])) {
  $gsea_custom = "yes";
}

$cmd = 'cd includes && php process_rnk.inc.php '.$unique.' '.$web_prefix.' '.$hpc_prefix.' '.$study_folder.' '.$raw_data_folder.' '.$temFile.' "'.$email.'" '.$user_genome.' '.$gsea.' '.$gsea_nplot.' '.$gsea_db.' '.$gsea_custom.' '.$temDB.' >> ../logs/nohup_rnk_'.$study_folder.'.txt 2>&1 &';
$cmd_echo = 'echo "'.$cmd.'\n"'.' >> ./logs/nohup_rnk_'.$study_folder.'.txt 2>&1 &';

shell_exec($cmd_echo);
// echo $cmd_echo;
shell_exec($cmd);

// $cmd = 'cd includes && php process_rnk.inc.php '.$unique.' '.$web_prefix.' '.$hpc_prefix.' '.$study_folder.' '.$raw_data_folder.' '.$temFile.' '.$email.' >> ../logs/nohup_'.$study_folder.'.txt 2>&1 &';
// shell_exec($cmd);
?>

<html>
  <head>
    <script src="js/jquery-3.5.0.js"></script>
    <link rel="stylesheet" href="CSS/style_gsea.css">
  </head>

  <body>
    <?php include("header.php"); ?>

    <div class="wrapper0">
      <h1>Your job was submitted!</h1>
      <p class="change">If you have provided your email address, you will receive an email reminder containing result link once the job is done.</p>
      <p class="change">If you didn't provide email, please take a note of the following link for your reference:</p>
      <a href='https://mccb.umassmed.edu/<?php echo $_resultFolder?>/gsea/<?php echo $study_folder; ?>?uid=<?php echo $unique; ?>' id="a-res">https://mccb.umassmed.edu/<?php echo $_resultFolder?>/gsea/<?php echo $study_folder; ?>?uid=<?php echo $unique; ?></a>
      <!-- $tem = "https://mccb.umassmed.edu/OneStopRNAseqRes/gsea/";
      <p><strong>'.$tem.$study_folder.'/name1</strong></p> -->
      <p class="change">Your results will be stored in our server for 3 days.</p>

    </div>

    <?php include("footer.html"); ?>
  </body>

</html>
