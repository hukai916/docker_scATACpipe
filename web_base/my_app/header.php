<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>OneStopRNAseq</title>
    <script src="js/jquery-3.6.3.js"></script>
    <link rel="stylesheet" href="CSS/reset_stylesheet.css">
    <link rel="stylesheet" href="CSS/style_header.css">
  </head>
    <header>
      <nav>
        <!-- <a href="#">
          <img src="img/lock.png" alt="logo-login" width=50px>
        </a> -->
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="#">Help</a>
            <ul>
              <li><a href="documents/users_guide.pdf" target="_blank">User's Guide</a></li>
              <li><a href="documents/description_of_output_files.pdf" target="_blank">Description of Output Files</a></li>
              <li><a href="documents/template_of_method_section.pdf" target="_blank">Template of Method Section</a></li>
              <li><a href="https://github.com/radio1988/OneStopRNAseq/tree/master/frontend" target="_blank">Ask developers!</a></li>
            </ul>
          </li>

          <!-- <li id="btn-admin">
            <form action="includes/../admin_login.php" method="post">
              <button name="admin_login">ADMIN</button>
            </form>
          </li> -->

        </ul>

        <ul class="right">
          <li><a href="view_history.php">View History</a></li>
          <li>
            <?php
              if (isset($_SESSION['userId'])) {
                echo '<a href="includes/logout.inc.php">Logout</a>';
              } else {
                echo '<a href="index_login.php?entry_type=fastq&analysis=analysis_1">Login</a>';
              }
             ?>
          </li>

          <!-- <li><a href="index_login.php?entry_type=fastq&analysis=analysis_1">Login</a></li> -->
        </ul>
      </nav>
    </header>
</html>
