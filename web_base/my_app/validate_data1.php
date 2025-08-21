<?php
session_start();
function multiexplode ($delimiters,$string) {
  $ready = str_replace($delimiters, $delimiters[0], $string);
  $launch = explode($delimiters[0], $ready);
  return  $launch;
}

// Trim user input to remove leading/trailing spaces
$_POST["sampleLabel"] = array_map("trim", $_POST["sampleLabel"]);
$_POST["groupLabel"]  = array_map("trim", $_POST["groupLabel"]);
$_POST["batchID"]     = array_map("trim", $_POST["batchID"]);
if (isset($_POST["seq"])) {
  $_POST["seq"]       = array_map("trim", $_POST["seq"]);
}

$error = "";

// Check to see if groupLabel contains special characters or if starts with numbers:
$resTem = array();
$errTem = array();
foreach($_POST["groupLabel"] as $k=>$v) {
  if (preg_match('/[^a-zA-Z0-9_]/', $v) or (is_numeric(substr($v, 0, 1)))) {
    array_push($resTem, $v);
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: group label must only contain letter, number or underscore and must not start with numbers! The following name(s) don't meet the requirements:".implode("; ", $errTem)."\n";
}

// Check to see if groupLabel too long
$resTem = array();
$errTem = array();
foreach($_POST["groupLabel"] as $k=>$v) {
  if (strlen($v) > 30) {
    array_push($resTem, $v);
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: group label must not exceed 30 characters! The following name(s) don't meet the requirements:".implode("; ", $errTem)."\n";
}

// Check to see if groupLabel contains only one unique value
$group_label_unique = array_unique($_POST["groupLabel"]);
if (count($group_label_unique) <= 1) {
  $error = $error."\n"."ERROR: must supply at least two unique group labels!\n";
}

// Check to see if every group contains at least 2 samples:
$countGroup = array_count_values($_POST["groupLabel"]);
$errTem     = array();
$resTem     = array();
foreach($countGroup as $k=>$v) {
  if ($v == 1) {
    array_push($resTem, $k);
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: each group must have at least 2 samples! The following groups have only one:".implode("; ", $errTem)."\n";
}

// Check to see if every group contains all batches:
$uniqBatch = array_unique($_POST["batchID"]);
$uniqGroup = array_unique($_POST["groupLabel"]);
$errTem    = array();

// echo "UniqGroup\n";
// foreach($uniqGroup as $k=>$v){
//   echo $k." -> ".$v."<br>";
// }
// echo "\n\n";

foreach($uniqGroup as $k=>$v) {
  $resBatch = array();
  for ($i = 0; $i < count($_POST["groupLabel"]); $i++) {
    if ($_POST["groupLabel"][$i] == $v) {
      // echo "\nHERE\n".$v." ";
      // echo $_POST["batchID"][$i];
      array_push($resBatch, $_POST["batchID"][$i]);
    }
  }

  $arr1 = array_values(array_unique($resBatch));
  $arr2 = array_values($uniqBatch);
  sort($arr1);
  sort($arr2); // Note taht sort returns True or False, not sorted array.

  if ($arr1 != $arr2) { // if the keys are different, the two arrays are also considered different, therefore, use array values instead. Also, the order might be different, so use sort.
    // echo "\nuniqueBatch: \n";
    // foreach($uniqBatch as $k=>$v){
    //   echo $k." -> ".$v."\n";
    // }
    // echo "\nunique_resBatch: \n";
    // foreach(array_unique($resBatch) as $k=>$v){
    //   echo $k." -> ".$v."\n";
    // }
    $tem = "\n    group ".'\''.$v.'\''.' lacks batch '.implode(", ", array_diff($uniqBatch, array_unique($resBatch)));
    array_push($errTem, $tem);
  }
}
if (!empty($errTem)) {
  // foreach($errTem as $k=>$v) {
  //   echo $k." -> ".$v."<br>";
  // }
  $error = $error."\n"."ERROR: each group must have all batches! The following group(s) don't contain all batches: ".implode("; ", $errTem)."\n";
}

// Do similiar check for sampleLabel: must not contain special characters and must not start with numbers
// Check to see if sampleLabel contain special characters:
$errTem = array();
$resTem = array();
foreach($_POST["sampleLabel"] as $k=>$v) {
  if (preg_match('/[^a-zA-Z0-9_]/', $v) or is_numeric(substr($v, 0, 1))) {
    array_push($resTem, $v);
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: sample label must only contain letter, number or underscore and must not start with numbers! The following name(s) don't meet the requirements:".implode("; ", $errTem)."\n";
}

// Check to see if sampleLabel too long:
$errTem = array();
$resTem = array();
foreach($_POST["sampleLabel"] as $k=>$v) {
  if (strlen($v) > 30) {
    array_push($resTem, $v);
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: sample label must not exceed 30 characters! The following name(s) don't meet the requirements:".implode("; ", $errTem)."\n";
}


// Check to see if there are duplicated sample labels:
$errTem = array();
$resTem = array();

$countTem = array_count_values($_POST["sampleLabel"]);

foreach($countTem as $k=>$v) {
  {
    if ($v > 1) {
      array_push($resTem, $k);
    }
  }
}
if (!empty($resTem)) {
  foreach($resTem as $k=>$v) {
    $tem = "\n    ".'\''.$v.'\'';
    array_push($errTem, $tem);
  }
  $error = $error."\n"."ERROR: sample labels must be unique, but duplicated sample labels are detected:".implode("; ", $errTem)."\n";
}

// Check to see if there are errors in file urls: must be unique and must end with correct suffix.
$arrTem = ['r1url', 'r2url', 'bamurl'];

foreach($arrTem as $k=>$v0) {
  if (isset($_POST[$v0])) {
    $_POST[$v0] = array_map("trim", $_POST[$v0]);
    //// Check if duplicated:
    $errTem    = array();
    $resTem    = array();
    $countTem  = array_count_values($_POST[$v0]);
    foreach($countTem as $k=>$v) {
      {
        if ($v > 1) {
          array_push($resTem, $k);
        }
      }
    }
    if (!empty($resTem)) {
      foreach($resTem as $k=>$v) {
        $tem = "\n    ".'\''.$v.'\'';
        array_push($errTem, $tem);
      }
      $error = $error."\n"."ERROR: file URL must be unique, but duplicates are detected:".implode("; ", $errTem)."\n";
    }

    //// Check to see if URL files end with with correct suffix:
    // If from dropbox links:
    if ($_SESSION["entrySource"] == "dropbox") {
      if ($v0 == "bamurl") {
        $test = ".bam";
      } else {
        $test = ".gz?dl=0"; // check for Dropbox URL pattern
        $test_fq = ".gz"; // check for Box URL pattern
        //Only allow fq.gz since md5check can only prepare one type, not a concern anymore since the names will be renamed to .fq.gz before md5check
      }
      foreach($_POST[$v0] as $k=>$v) {
        if (!($v0 == "bamurl")) {
          if ((!(substr_compare($v, $test, strlen($v)-strlen($test), strlen($test)) === 0)) && (!(substr_compare($v, $test_fq, strlen($v)-strlen($test_fq), strlen($test_fq)) === 0))) {
            $temErr = "\n"."ERROR: the following file URL must end with ".'\''.'.gz'.'\''."\n    ".'\''.$v.'\'';
            $error = $error.$temErr;
            break;
          }
        } else {
          if (!(substr_compare($v, $test, strlen($v)-strlen($test), strlen($test)) === 0)) {
            $temErr = "\n"."ERROR: the following file URL must end with ".'\''.'.bam'.'\''."\n    ".'\''.$v.'\'';
            $error = $error.$temErr;
            break;
          }
        }
      }
    } else if ($_SESSION["entrySource"] == "hpcc") {
      if ($v0 == "bamurl") {
        $test = ".bam";
      } else {
        $test = ".gz";
        $test_fq = ".gz"; // only allow .fq.gz cause md5check code only support one; not a concern anymore since the name will be renamed
      }
      foreach($_POST[$v0] as $k=>$v) {
        if (!($v0 == "bamurl")) {
          if ((!(substr_compare($v, $test, strlen($v)-strlen($test), strlen($test)) === 0)) && (!(substr_compare($v, $test_fq, strlen($v)-strlen($test_fq), strlen($test_fq)) === 0))) {
            $temErr = "\n"."ERROR: the following file URL must end with ".'\''.'.gz'.'\''."\n    ".'\''.$v.'\'';
            $error = $error.$temErr;
            break;
          }
        } else {
          if (!(substr_compare($v, $test, strlen($v)-strlen($test), strlen($test)) === 0)) {
            $temErr = "\n"."ERROR: the following file URL must end with ".'\''.'.bam'.'\''."\n    ".'\''.$v.'\'';
            $error = $error.$temErr;
            break;
          }
        }
      }
    }

  }
}

// Check to see if there are duplicated MD5 files:
$arrTem = ['r1md5', 'r2md5', 'bammd5'];

foreach($arrTem as $k=>$v0) {
  if (isset($_POST[$v0])) {
    $_POST[$v0] = array_map("trim", $_POST[$v0]);
    //// Check if duplicated:
    $errTem    = array();
    $resTem    = array();
    $countTem  = array_count_values($_POST[$v0]);
    foreach($countTem as $k=>$v) {
      {
        if ($v > 1) {
          array_push($resTem, $k);
        }
      }
    }
    if (!empty($resTem)) {
      foreach($resTem as $k=>$v) {
        if (strlen($v) > 1) { // Skip MD5 if it is empty.
          $tem = "\n    ".'\''.$v.'\'';
          array_push($errTem, $tem);
        }
      }
      if (!empty($errTem)) {
        $error = $error."\n"."ERROR: MD5 files must be unique, but duplicates are detected:".implode("; ", $errTem)."\n";
      }
    }
  }
}

// Check to see if all SRX IDs are valid:
if (isset($_POST["srx"])) {
  foreach($_POST["srx"] as $k=>$v) {
    if ($v == "not_found") {
      $error = $error."\n"."ERROR: some SRX ID(s) are not found, they are possibly not public yet!\n";
      break;
    }
  }
}

// Check to see if all Seq type are valid: either PAIRED or SINGLE:
if (isset($_POST["seq"])) {
  foreach($_POST["seq"] as $k=>$v) {
    if (!((strcasecmp($v, "single") == 0) || (strcasecmp($v, "paired") == 0))) {
      $error = $error."\n"."ERROR: Seq type can only be either SINGLE or PAIRED!\n";
      break;
    }
  }
}

// Check to see when data from hpcc space and if paths are similar to each other:
if ($_SESSION["entrySource"] == "hpcc") {
  $arrTem = ['r1url', 'r2url', 'bamurl'];
  $pathArr = [];
  foreach($arrTem as $k=>$v0) {
    if (isset($_POST[$v0])) {
      foreach($_POST[$v0] as $kk=>$vv) {
        $pathTem = dirname($vv);
        if (!in_array($pathTem, $pathArr)) {
          array_push($pathArr, $pathTem);
        }
      }
    }
  }
  if (count($pathArr) > 1) {
    $error = $error."\nWARNING: the following file paths might be wrong, please double check!";
    foreach($pathArr as $k=>$v) {
      $error = $error."\n".$v;
    }
  }
}

// For external user, check to see if sample number exceeds 24, if so, prevent user from submitting.

function endsWith( $haystack, $needle ) {
  $length = strlen( $needle );
    if( !$length ) {
      return true;
    }
    return substr( $haystack, -$length ) === $needle;
} # https://stackoverflow.com/questions/834303/startswith-and-endswith-functions-in-php
if (!(endsWith($_SESSION["email"], "@umassmed.edu"))) {
  if (count($_POST["sampleLabel"]) > 32) {
    $error = $error."\nERROR: sample number exceeds 32, pls split into multiple jobs!";
  }
}

echo $error;
 ?>
