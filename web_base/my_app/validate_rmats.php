

// session_start();
//
// $analysis3Target = array(); // Group A
// $analysis3Input  = array(); // Group B
// $analysis1Target = array();
// $analysis1Target = array();
//
// foreach($_POST as $k=>$v) {
//   if (strpos($k, "analysis3ContrastTargetGroup") !== false) { // note, if (strpos()) won't evalluate to 1.
//     array_push($analysis3Target, $v);
//   }
//   if (strpos($k, "analysis3ContrastInputGroup_") !== false) {
//     array_push($analysis3Input, $v);
//   }
// }
//
// $error = "";
//
// // For rMATS, both big group A and B must have more than 3 samples:
// foreach(range(0, count($analysis3Target) - 1) as $i) {
//   // $groupTem = array_merge($_SESSION["analysis3Target"][$i], $_SESSION["analysis3Input"]);
//   $groupTem = $analysis3Target[$i];
//   $resTem   = array();
//   foreach($groupTem as $k=>$v) {
//     foreach($_SESSION["groupLabel"] as $kk=>$vv) {
//       if ($v == $vv) {
//         array_push($resTem, $vv);
//       }
//     }
//   }
//
//   if (count($resTem) < 3) {
//     $error = $error."\n"."ERROR: for AS analysis, rMATS requires both GroupA/B to have at least 3 samples.\n";
//     break;
//   }
//
//   $groupTem = $analysis3Input[$i];
//   $resTem   = array();
//   foreach($groupTem as $k=>$v) {
//     foreach($_SESSION["groupLabel"] as $kk=>$vv) {
//       if ($v == $vv) {
//         array_push($resTem, $vv);
//       }
//     }
//   }
//   if (count($resTem) < 3) {
//     $error = $error."\n"."ERROR: for AS analysis, rMATS requires both GroupA/B to have at least 3 samples.\n";
//     break;
//   }
// }
//
// $error = ""; // for now, the AS doesn't need validation anymore.
//
// echo $error;
