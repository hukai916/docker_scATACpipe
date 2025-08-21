<!DOCTYPE html>
<html>
  <head>
    <?php include("header.php"); ?>
    <script src="js/jquery-3.5.0.js"></script>
    <link rel="stylesheet" href="CSS/style_de.css">
  </head>

  <body>
    <div class="wrapper">
      <div id="div-form">
        <form id="form-param" method="post" enctype="multipart/form-data" action="upload_count.php">
          <div class="div-form div_email">
            <label for="email"><strong>Email address (not required):</strong></label>
            <input id="input-email" type="text" name="email" value="">
          </div>

          <div class="div-form div_referenceGenome">
            <p id="p-upload"><strong>Choose reference genome:</strong></p>
          <!-- this div will be toggled dynamically, default is for PE -->
            <div class="data-upload div-genome">
              <select class="user-genome" name="user-genome">
                <option value="homo_sapiens"><i>Homo sapiens</i></option>
                <option value="mus_musculus" selected><i>Mus musculus (select this if using exmaple count file)</i></option>
                <option value="caenorhabditis_elegans"><i>Caenorhabditis elegans</i></option>
                <option value="saccharomyces_cerevisiae"><i>Saccharomyces cerevisiae</i></option>
                <option value="drosophila_melanogaster"><i>Drosophila melanogaster</i></option>
                <option value="danio_rerio"><i>Danio rerio</i></option>
              </select>
            </div>
          </div>

          <div class="div-form div_dataUpload">
            <p id="p-upload"><strong>Upload your count file:</strong><a href="examples_files/file_formats/" target="_blank" style="padding-left: 2rem">see all compatible file formats</a> - <a href="examples_files/file_formats/count_file_format.readme.txt" target="_blank">readme</a></p>
          <!-- this div will be toggled dynamically, default is for PE -->
            <div class="data-upload">
              <input id="input-file" type="file" name="count" required>
              <input type="hidden" id="input-file-type" name="input_file_type" value="">
              <!-- <button type="button" id="button-example" onclick="window.location('examples_files/example_rankfile.rnk')">Example file</button> -->
              <a class="a-download" href="examples_files/example_countfile.txt" download>Example file</a>
              <!-- You can also use button onclick like below, however, some browser might block the popup and no download dialog will show up -->
              <!-- <button type="button" id="button-example" onclick="window.location = 'examples_files/example_rankfile.rnk'">Example file</button> -->
            </div>
          </div>

          <div class="div-form div_dataUpload">
            <p id="p-upload"><strong>Upload your metadata file:</strong></p>
          <!-- this div will be toggled dynamically, default is for PE -->
            <div class="data-upload">
              <input id="input-file" type="file" name="meta" required>
              <!-- <button type="button" id="button-example" onclick="window.location('examples_files/example_rankfile.rnk')">Example file</button> -->
              <a class="a-download" href="examples_files/example_meta.xlsx" download>Example file</a>
              <!-- You can also use button onclick like below, however, some browser might block the popup and no download dialog will show up -->
              <!-- <button type="button" id="button-example" onclick="window.location = 'examples_files/example_rankfile.rnk'">Example file</button> -->
            </div>
          </div>

          <div class="div-form div_dataUpload">
            <p id="p-upload"><strong>Upload your contrast file:</strong></p>
          <!-- this div will be toggled dynamically, default is for PE -->
            <div class="data-upload">
              <input id="input-file" type="file" name="contrast" required>
              <!-- <button type="button" id="button-example" onclick="window.location('examples_files/example_rankfile.rnk')">Example file</button> -->
              <a class="a-download" href="examples_files/example_contrastfile.xlsx" download>Example file</a>
              <!-- You can also use button onclick like below, however, some browser might block the popup and no download dialog will show up -->
              <!-- <button type="button" id="button-example" onclick="window.location = 'examples_files/example_rankfile.rnk'">Example file</button> -->
            </div>
          </div>


          <!-- Add in gsea db option plut the selection of db -->
          <div class="div_gsea" style="font-weight: 700; font-size: 22px; padding-left: 1rem; margin-top: 1rem">
            <input class="input-analysis div-analysis_6" name="gseaSelect" id="input-gsea" type="checkbox">Gene Set Enrichment Analysis (GSEA)
          </div>

          <div id="div_gsea_db" style="display: none; padding-left: 2rem; font-size: 20px;">
            <div id="newStudyInput-gsea" class="newStudyInput">
              <p>Please specify the number of top gene sets to be plotted<a class="a-questions" href="includes/nplots.html" target="_blank"><img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p><input type="number" name="newNPLOTS" value="100" style="width: 90%; height: 1.5rem; margin-top: 0.5rem" required>

              <p style="padding-top: 15px;">Please choose the GSEA db<a class="a-questions" href="about.php#gsea-note" target="_blank"><img style="width:1.7rem; vertical-align:text-bottom;" src="images/question_mark.svg" alt="?"></a></p>

              <div id="newGSEAdb_wrapper">
               <div class="div-analysis" id="div-gsea-default">
                 <input type="checkbox" class="gsea-checkbox" name="newGSEA-default" value="default" id="gsea-default" checked>Default db (only applicable to human and mouse)
               </div>

               <div class="div-analysis" id="div-gsea-choose">
                 <input id="choose-gsea" type="checkbox" class="gsea-checkbox" name="newGSEA-custom" value="upload" id="gsea-upload">Upload db (You can download dbs from <a href="https://mccb.umassmed.edu/msigdbr" target="_blank">here</a>.)
               </div>

               <div class="div-analysis" id="div-gsea-upload" style="display: none">
                 <input id="input-gsea-upload" style="width: 88% !important; background-color: white; margin-top: 10px;" type="file" name="newGSEAdbUpload">
               </div>
              </div>
            </div>
          </div>

          <script>
            let select_gsea = document.querySelector("#input-gsea");
            let gsea_upload = document.querySelector("#div_gsea_db");
            let gsea_choose = document.querySelector("#choose-gsea");
            let div_gsea_upload = document.querySelector("#div-gsea-upload");

            const changeGSEA = function() {
              let checked = $(".gsea-checkbox:checked").length;
              if (!checked) {
                alert("You must check at least one GSEA db!");
                let pickedGenome = document.querySelector(".user-genome");
                let defaultGenome = ["homo_sapiens", "mus_musculus"];
                if (defaultGenome.includes(pickedGenome.value)) {
                  document.querySelector("#gsea-default").checked = "true";
                } else {
                  document.querySelector("#choose-gsea").checked = "true";
                }
                return false;
              }
            }

            select_gsea.addEventListener("change", function(e) {
              if (select_gsea.checked === true) {
                gsea_upload.style.display = "block";
                select_gsea.value = "gsea-selected";
              } else {
                gsea_upload.style.display = "none";
                select_gsea.value = "default";
              }
            })

            gsea_choose.addEventListener("change", function(e) {
              if (gsea_choose.checked === true) {
                div_gsea_upload.style.display = "block";
                document.querySelector("#input-gsea-upload").required = true;
              } else {
                div_gsea_upload.style.display = "none";
                document.querySelector("#input-gsea-upload").required = false;
              }
            })

            let tem2 = document.querySelectorAll(".gsea-checkbox");
            for (let item of tem2) {
              item.addEventListener("change", changeGSEA);
            }
          </script>


          <div class="div-form div_submit">
            <button id="button-submit" type="submit" name="button">Submit</button>
            <!-- <input type="submit" value="Upload"> -->
          </div>
        </form>
      </div>
    </div>
    <?php include('footer.html'); ?>

    <!-- Check to see if any count file input satisfy format requirements -->
    <script>
      $(document).ready(function() {
        let countFile = document.querySelector("#input-file");
        countFile.addEventListener("change", function(e) {
          let suffix = countFile.value.split('.').pop().toLowerCase();
          let acceptedSuffix = ["txt", "xlsx"];
          if (!acceptedSuffix.includes(suffix)) {
            // countFile.value = ""; // below works
            document.querySelector("#input-file-type").value = "";
            document.querySelector("#input-file").value = ""; // Cleanup
            alert("COUNT file must end with .txt or .xlsx, but ." + suffix + " uploaded!");
          } else {
            document.querySelector("#input-file-type").value = suffix;
            }
          })

          let gseaDb = document.querySelector("#input-gsea-upload");
          gseaDb.addEventListener("change", function(e) {
            let temArr = gseaDb.value.split('.')
            console.log("first: ");
            console.log(temArr);
            let suffix = temArr.pop().toLowerCase();
            console.log("second: ");
            console.log(temArr);
            let filename = temArr.join('.');
            let basename = filename.split(/[\\/]/).pop();

            let acceptedSuffix = ["gmt"];
            if (!acceptedSuffix.includes(suffix) || (basename.match(/[^0-9a-zA-Z_$]/) != null)) {
              alert("Uploaded gmt file shoudl have a file name that ends with .gmt and only contains letters, numbers and underscore _");
              gseaDb.value = "";
            }

            console.log(basename);
          })

        }
      );
    </script>
  </body>
</html>
