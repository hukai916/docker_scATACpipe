<?php
  session_start();
?>

<?php
// Admin can add new users:
echo "LIST OF USERS";
require 'includes/dbh.inc.php';
$sql = "SELECT idUsers FROM users";
$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($_idUsers_tem);
while ($stmt->fetch()) {
  $_idUsersAll[] = $_idUsers_tem;
}

function retrieveUserInfo($_idS, $conn) {
  $sql = "SELECT idUsers, uidUsers, role, emailUsers, isEmailVerified FROM users WHERE idUsers = '$_idS'";
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $stmt->bind_result($_idUsers, $_uidUsers, $_role, $_emailUsers, $_isEmailVerified);
  $stmt->fetch();
  $stmt->close();
  return array($_idUsers, $_uidUsers, $_role, $_emailUsers, $_isEmailVerified);
}

function retrieveNumStudy($_idUsers, $conn) {
  $sql = "SELECT uidStudy FROM study WHERE idUsers = '$_idUsers'"; # note, if not using ?, for s type, quote is required
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $stmt->bind_result($_numStudy);
  while($stmt->fetch()) {
    $numStudy[] = $_numStudy;
  }
  $stmt->close();
  if (!isset($numStudy)) {
    return 0;
  }
  else {
    return count($numStudy);
  }
}

function getUserStatus($_idUsers, $conn) {
  $sql = "SELECT userStatus FROM users WHERE idUsers = '$_idUsers'";
  $stmt = $conn->prepare($sql);
  $stmt->execute();
  $stmt->bind_result($_userStatus);
  $stmt->fetch();
  return $_userStatus;
}


echo '<table>';
echo '  <thead>
          <tr>
            <th scope="col">#</th>

            <th scope="col">UserID</th>
            <th scope="col">Role</th>
            <th scope="col">Email</th>
            <th scope="col">Email_verified</th>
            <th scope="col">Num_study</th>
            <th scope="col">User_status</th>
          </tr>
        </thead>
        <tbody>';

foreach(range(0, sizeof($_idUsersAll) - 1) as $i) {
  list($_idUsers, $_uidUsers, $_role, $_emailUsers, $_isEmailVerified) = retrieveUserInfo($_idUsersAll[$i], $conn);
  if (!$_role == 'admin') {$_role = 'user';}

$numStudy = retrieveNumStudy($_idUsers, $conn);
$userStatus = getUserStatus($_idUsers, $conn);
if ($userStatus == 1) {
  $userStatusText = 'Active';
  $toggle_btn = "Inactivate"; }
else if ($userStatus == 0) {
  $userStatusText = "Inactive";
  $toggle_btn = "Activate"; }
else {
  $userStatusText = "Undetermined";
  $toggle_btn = "?";}


echo '    <tr>';
echo '      <td>'.$i.'</td>';
//echo '      <td>'.$_idUsers.'</td>';
echo '      <td>'.$_uidUsers.'</td>';
echo '      <td>'.$_role.'</td>';
echo '      <td>'.$_emailUsers.'</td>';
echo '      <td>'.$_isEmailVerified.'</td>';
echo '      <td>'.$numStudy.'</td>';
echo '      <td>'.$userStatusText.'</td>';
echo '      <td>
              <form action="includes/delete_user.php?delete='.$_idUsers.'" method="post">
                <button type="submit" name="delete_user_'.$_idUsers.'">'.$toggle_btn.'</button>
              </form>
              </td>';
echo '    </tr>'; }
echo '  </tbody>';
echo '</table>';


// Add new user:
echo "<br>";
echo "ADD NEW USER";

echo '<table>';
echo '  <thead>
        <tr>
          <th scope="col">UserID</th>
          <th scope="col">Role</th>
          <th scope="col">Email</th>
          <th scope="col">Password</th>
          <th scopt="col">PasswordRepeat</th>
        </tr>
      </thead>
      <tbody>';

echo '  <form action="includes/add_new.php" method="post">';
echo '    <tr>';
echo '       <td><input type="text", name="userID" required></td>';
echo '       <td>
                <input type="radio" name="role" value="user" checked>User
                <input type="radio" name="role" value="admin">Admin
             </td>';
echo '       <td><input type="text", name="Email" required></td>';
echo '       <td><input type="password", name="Password" required></td>';
echo '       <td><input type="password", name="PasswordRepeat" required></td>';

echo '       <td><button type="submit" name="add_new_user">Add</button></td>';
echo '    </tr>';
echo '  </form>';
echo '</tbody>';
echo '</table>';

if ($_SESSION['added'] == "Yes") {
  echo "Added!";
  unset($_SESSION['added']);
}

$conn->close();

#echo sizeof($numStudy);
