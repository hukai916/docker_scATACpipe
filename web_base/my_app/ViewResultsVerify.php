<?php
$userID = $_POST["userID"];
$userHPCC = $_POST["userHPCC"];
$mountTarget = $_POST["mountTarget"];
$mountDist = $_POST["mountDist"];
$userPW = $_POST["userPW"];
// echo json_encode($userID);


// echo "private_key: ".$user_id."_".$hpccID."<br>";
// echo "target: ".$mountTarget."<br>";
// echo "dest: ".$mountDestination."<br>";
// echo "passPhrase: ".$user_id."_"."PASS_placehoder"."<br>";
// echo "accountID: ".$hpccID."<br>";
//

$cmdMount = 'expect -d -f autoMount.exp '.$userID.'_'.$userHPCC.' '.$mountTarget.' '.$mountDist.' '.$userID.'_'.$userPW.'_placeholder'.' '.$userHPCC." > logs/log_todel.txt 2>&1";
// exec("mkdir ".$mountDist);

// $output = exec($cmdMount);
$res = "touch ".$mountDist."/from_server.txt";
// exec("touch ".$mountDist."/from_server.txt");

$cmdMountConfirm = 'mountpoint '.$mountTarget;
// $output = exec($cmdMountConfirm);
// $res = exec("w");
shell_exec("sshfs -o ServerAliveInterval=15,nonempty,reconnect,allow_other,follow_symlinks,uid=1000,gid=1000 -o IdentityFile=~/.ssh/id_rsa kh45w@192.168.201.132:/project/umw_yong-xu_wang/OneStopRNAseq/users/148/Example_study1_10.19.24-12.07.2020 /var/www/html/OneStopRNAseqResUMMS/users/148/Example_study1_10.19.24-12.07.2020 > logs/log_todel.txt 2>&1");

//
//
// $res = "";
// $res = $cmdMount;
// echo json_encode(exec("less logs/log_todel.txt"));
echo json_encode(shell_exec("cat logs/log_todel.txt")); // must use json_encode, otherwise ajax always goes to failed

 ?>
