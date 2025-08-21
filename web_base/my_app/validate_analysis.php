<?php
session_start();

$analysis1Target = array(); // Each element of the array is all targets for a certain contrast
$analysis1Input  = array();
$analysis3Target = array();
$analysis3Input  = array();

foreach($_POST as $k=>$v) {
  if (strpos($k, "analysis3ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis3Target, $v);
  }
  if (strpos($k, "analysis3ContrastInputGroup_") !== false) {
    array_push($analysis3Input, $v);
  }
  if (strpos($k, "analysis1ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis1Target, $v);
  }
  if (strpos($k, "analysis1ContrastInputGroup_") !== false) {
    array_push($analysis1Input, $v);
  }
}

// Make sure there is no empty group checkbox, and no mismatched groups.
// both GROUP A and B must have at least 1 sample group.
$analysis1_input_groups   = [];
$analysis1_target_groups  = [];
$analysis3_input_groups   = [];
$analysis3_target_groups  = [];
foreach($_POST as $k=>$v) {
  if (strpos($k, "analysis1ContrastInputGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis1_input_groups, str_replace("Input", "Target", $k));
  }
  if (strpos($k, "analysis1ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis1_target_groups, $k);
  }
  if (strpos($k, "analysis3ContrastInputGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis3_input_groups, str_replace("Input", "Target", $k));
  }
  if (strpos($k, "analysis3ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
    array_push($analysis3_target_groups, $k);
  }
}
if (!($analysis1_input_groups == $analysis1_target_groups)) {
  $error = $error."\nERROR: both GROUP A and B must have at least 1 sample group! (DESeq2)\n";
}
if (!($analysis3_input_groups == $analysis3_target_groups)) {
  $error = $error."\nERROR: both GROUP A and B must have at least 1 sample group! (rMATS/DEXSeq)\n";
}

// No contrasting group should have overlapping sample group:
foreach(range(0, max(count($analysis1Target), count($analysis1Input)) - 1) as $i) {
  $groupTemTarget = $analysis1Target[$i];
  $groupTemInput  = $analysis1Input[$i];
  if (!empty(array_intersect($groupTemTarget, $groupTemInput))) {
    $error = $error."\nERROR: overlapping sample group(s) are not allowed in contrasting GROUP A and B! (DESeq2)\n";
    break;
  }
}
foreach(range(0, max(count($analysis3Target), count($analysis3Input)) - 1) as $i) {
  $groupTemTarget = $analysis3Target[$i];
  $groupTemInput  = $analysis3Input[$i];
  if (!empty(array_intersect($groupTemTarget, $groupTemInput))) {
    $error = $error."\nERROR: overlapping sample group(s) are not allowed in contrasting GROUP A and B! (rMATS/DEXSeq)\n";
    break;
  }
}

// No duplicate contrasts are allowed:
$analysis1_target_input = [];
foreach(range(0, max(count($analysis1Target), count($analysis1Input)) - 1) as $i) {
  $groupTemTarget = $analysis1Target[$i];
  $groupTemInput  = $analysis1Input[$i];
  $unique_string  = "";
  foreach(range(0, count($groupTemTarget)) as $j) {
    $unique_string  = $unique_string."_".$groupTemTarget[$j];
  }
  foreach(range(0, count($groupTemInput)) as $j) {
    $unique_string  = $unique_string."_".$groupTemInput[$j];
  }
  array_push($analysis1_target_input, $unique_string);
}
if (count($analysis1_target_input) != count(array_unique($analysis1_target_input))) {
  $error = $error."\nERROR: duplicate contrasts are not allowed (DESeq2)!\n";
}

$analysis3_target_input = [];
foreach(range(0, max(count($analysis3Target), count($analysis3Input)) - 1) as $i) {
  $groupTemTarget = $analysis3Target[$i];
  $groupTemInput  = $analysis3Input[$i];
  $unique_string  = "";
  foreach(range(0, count($groupTemTarget)) as $j) {
    $unique_string  = $unique_string."_".$groupTemTarget[$j];
  }
  foreach(range(0, count($groupTemInput)) as $j) {
    $unique_string  = $unique_string."_".$groupTemInput[$j];
  }
  array_push($analysis1_target_input, $unique_string);
}
if (count($analysis3_target_input) != count(array_unique($analysis3_target_input))) {
  $error = $error."\nERROR: duplicate contrasts are not allowed (rMATS/DEXSeq)!\n";
}

echo $error;
 ?>
