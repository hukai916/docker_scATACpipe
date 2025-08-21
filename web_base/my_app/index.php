<?php
session_start(); ?>

<html>

  <head>
    <script src="js/jquery-3.5.0.js"></script>
    <link rel="stylesheet" href="CSS/index_workflow.css">
  </head>

  <body>
    <?php include("header.php"); ?>

    <div id="main-div_index">
      <!-- <div style="background-color: rgb(227, 225, 223);">
        <h1 style="color: red; font-size: 25px; height: 40px;">Planned outage: Oct-19 12:00pm ~ Oct-22 5:00pm. Please don't submit new jobs during that time.</h1>
      </div> -->

      <div id="div_intro" style="height: 760px;">
        <div class="div_spacer0"></div>

        <div id="div_desc">
          <div class="div_spacer"></div>

          <div id="div_text">
            <h2>OneStopRNAseq</h2>
            <p style="font-size: 15px; padding-top: 12px">A web application for comprehensive and efficient analyses of RNA-seq data. <span style="color: red">Due to limited resources, this application is restricted to academic users only.</span></p>
            <!-- <p style="font-size: 15px; padding-top: 12px">A web application for comprehensive and efficient analyses of RNA-seq data. <span style="color: red">Maintenance break: 05/23/2022 - 05/27/2022.</span></p> -->
          </div>

          <div class="div_spacer"></div>

          <div id="div_introflow">
            <p id="p_choose"><strong>(Click one of the black boxes on the right panel to start the analysis)</strong></p>
            <div class="div_pipeline_wrapper">
              <!-- for formating purpose only -->
              <div class="pipeline" id="div_qc">
                <div class="pipeline_table tooltip">
                  <!-- pipeline_table is just for formatting purpose -->
                  <p class="p2">Quality Control               (QC)</p>
                  <!-- Intentioanlly leave some leading and trailing space for it to take two lines to center it -->
                  <span class="tooltiptext">FastQC, MultiQC, QoRTs, SAMStat and samtools will be leveraged.</span>
                </div>
              </div>

              <div class="pipeline" id="div_deseq2">
                <div class="pipeline_table tooltip">
                  <!-- pipeline_table is just for formatting purpose -->
                  <p class="p2">Differential Gene Expression Analysis (DGE)</p>
                  <span class="tooltiptext">DESeq2 is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_as">
                <div class="pipeline_table tooltip">
                  <!-- pipeline_table is just for formatting purpose -->
                  <p class="p2">Differential Alternative Splicing Analysis (DAS)</p>
                  <span class="tooltiptext">rMATS is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_deu">
                <div class="pipeline_table tooltip">
                  <p class="p2">Differential Exon Usage Analysis (DEU)</p>
                  <span class="tooltiptext">DEXSeq is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_gsea">
                <div class="pipeline_table tooltip">
                  <p class="p2">Gene Set Enrichment Analysis (GSEA)</p>
                  <span class="tooltiptext">GSEA is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_dte">
                <div class="pipeline_table tooltip">
                  <p class="p2">Differential Transposable Element Analysis (DTE)</p>
                  <span class="tooltiptext">SalmonTE is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_ase">
                <div class="pipeline_table tooltip">
                  <p class="p2">Allele Specific Expression Quantification (ASE)</p>
                  <span class="tooltiptext">GATK is leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_assembly">
                <div class="pipeline_table tooltip">
                  <p class="p2">Assembly Analysis (Assembly)</p>
                  <span class="tooltiptext">HISAT2 and StringTie are leveraged in our pipeline.</span>
                </div>
              </div>

              <div class="pipeline" id="div_go">
                <div class="pipeline_table tooltip">
                  <p class="p2">GO and KEGG enrichment analysis</p>
                  <span class="tooltiptext">to be added.</span>
                </div>
              </div>


              <!-- <div class="pipeline" id="div_visualization">
                <div class="pipeline_table">
                  <p class="p2">Visualizations</p>
                </div>
              </div> -->
            </div>

          </div>

          <div class="div_spacer"></div>
        </div>

        <div class="div_spacer0"></div>
      </div>

      <div id="div_workflow" style="height: 760px;">
        <div class="div_spacer0"></div>

        <div id="div_workflow_wrapper">
          <div id="div_img_wrapper">

            <!-- <div id="test">
              <a href="index_login_analysis4.php?entry_type=bam&analysis=analysis_4">scRNA preprocessing</a>
            </div> -->

            <div id="div_workflow_img">
              <div class="image-map-container">
                <img id="img_workflow" src="images/workflow.latest.svg" alt="" usemap="#image-map">
                <div class="map-selector">
                </div>
              </div>

              <!-- Image Map Generated by http://www.image-map.net/ -->
              <!-- <map name="image-map" id="image-map">
                  <area target="" alt="" title="" href="index_login.php?entry_type=fastq&analysis=analysis_1" coords="203,-1,345,64" shape="rect">
                  <area target="" state="test" alt="" title="" href="index_login_analysis4.php?entry_type=bam&analysis=analysis_4" coords="203,151,346,209" shape="rect">
                  <area target="" alt="" title="" href="entry_de.php" coords="204,299,346,360,201,355,346,298" shape="rect">
                  <area target="" alt="" title="" href="entry_gsea.php" coords="202,587,345,647" shape="rect">
                  <area target="" alt="" title="" href="https://mccb.umassmed.edu/shiny-apps/" coords="200,450,203,443,208,441,335,442,345,448,344,492,341,499,335,503,212,503,204,500,200,494,200,472" shape="poly">
              </map> -->
              <!-- <map name="image-map" id="image-map">
                  <area target="" alt="" title="" href="index_login.php?entry_type=bam&amp;analysis=analysis_1" coords="13,7,21,3,28,1,142,1,149,3,158,7,164,14,168,22,169,33,166,44,162,51,156,56,143,60,116,60,26,60,11,54,4,43,3,31,4,19,8,13" shape="poly">
                  <area target="" alt="" title="" href="index_login.php?entry_type=fastq&amp;analysis=analysis_1" coords="215,4,335,53" shape="rect">
                  <area target="" alt="" title="" href="index_login.php?entry_type=bam&amp;analysis=analysis_1" coords="216,201,335,252" shape="rect">
                  <area target="" alt="" title="" href="entry_de.php" coords="215,401,336,450" shape="rect">
                  <area target="" alt="" title="" href="entry_gsea.php" coords="216,601,333,649" shape="rect">
                  <area target="" alt="" title="" href="https://mccb.umassmed.edu/shiny-apps/" coords="420,601,511,601,523,605,531,614,534,624,533,634,529,640,523,646,510,651,418,650,404,644,399,637,396,626,398,617,404,608,412,603" shape="poly">
              </map> -->

              <!-- <map name="image-map" id="image-map">
                  <area target="" alt="" title="" href="index_login.php?entry_type=fastq&amp;analysis=analysis_1" coords="214,2,335,50" shape="rect">
                  <area target="" alt="" title="" href="index_login.php?entry_type=bam&amp;analysis=analysis_1" coords="214,201,334,249" shape="rect">
                  <area target="" alt="" title="" href="entry_de.php" coords="215,399,335,448" shape="rect">
                  <area target="" alt="" title="" href="entry_gsea.php" coords="214,600,333,647" shape="rect">
                  <area target="" alt="" title="" href="https://mccb.umassmed.edu/shiny-apps/" coords="420,601,510,601,519,603,528,611,531,618,532,627,529,637,523,644,512,649,419,650,408,646,397,633,396,621,406,605" shape="poly">
              </map> -->

              <map name="image-map" id="image-map">
                  <area target="" alt="" title="" href="index_login.php?entry_type=fastq&amp;analysis=analysis_1" coords="201,5,314,51" shape="rect">
                  <area target="" alt="" title="" href="index_login.php?entry_type=bam&amp;analysis=analysis_1" coords="201,197,315,243" shape="rect">
                  <area target="" alt="" title="" href="entry_de.php" coords="201,388,315,435" shape="rect">
                  <area target="" alt="" title="" href="entry_gsea.php" coords="200,583,315,628" shape="rect">
                  <area target="" alt="" title="" href=" https://mccb.umassmed.edu/shiny-apps/" coords="385,488,424,487,471,488,479,491,484,497,489,505,490,512,489,522,486,529,480,535,473,539,466,539,384,540,374,536,367,531,363,523,362,514,364,504,367,497,373,491,379,488" shape="poly">
              </map>


              <script src="js/jquery.maphilight.js" type="text/javascript"></script>
              <script type="text/javascript">
                $('img').maphilight();
              </script>
            </div>
          </div>
        </div>

        <div class="div_spacer0"></div>
      </div>
    </div>

  <?php include('footer.html'); ?> <!-- This old fashioned server-side php code turns out to be good and easy for inserting html pages. -->

  </body>
  <!-- Make analysis selection dynamic: -->
  <!-- <script>
    // let toggle_workflow = 1;
    let toggle_deseq2 = 0;
    let toggle_gsea   = 0;
    let toggle_as     = 0;
    let toggle_visualization = 0;

    $(document).ready(function() {
      $('#div_deseq2').click(function() {
        if (toggle_deseq2 == 0) {
            $('#div_workflow').load("entry_deseq2.php");
            toggle_deseq2 = 1;
            toggle_gsea   = 0;
            toggle_as     = 0;
            toggle_visualization = 0;
          } else {
            $('#div_workflow').load("workflow.html");
            toggle_deseq2 = 0;
          }
       })
     });

    $(document).ready(function() {
       $('#div_gsea').click(function() {
         if (toggle_gsea == 0) {
             $('#div_workflow_wrapper').load("entry_gsea.php");
             toggle_deseq2 = 0;
             toggle_gsea   = 1;
             toggle_as     = 0;
             toggle_visualization = 0;
           } else {
             $('#div_workflow_wrapper').load("workflow.html");
             toggle_gsea = 0;
           }
        })
      });

    $(document).ready(function() {
      $('#div_as').click(function() {
        if (toggle_as == 0) {
            $('#div_workflow_wrapper').load("entry_as.php");
            toggle_deseq2 = 0;
            toggle_gsea   = 0;
            toggle_as     = 1;
            toggle_visualization = 0;
          } else {
            $('#div_workflow_wrapper').load("workflow.html");
            toggle_as = 0;
          }
       })
     });

    $(document).ready(function() {
       $('#div_visualization').click(function() {
         if (toggle_visualization == 0) {
             $('#div_workflow_wrapper').load("entry_visualization.php");
             toggle_deseq2 = 0;
             toggle_gsea   = 0;
             toggle_as     = 0;
             toggle_visualization = 1;
           } else {
             $('#div_workflow_wrapper').load("workflow.html");
             toggle_visualization = 0;
           }
        })
      });
  </script> -->
</html>
