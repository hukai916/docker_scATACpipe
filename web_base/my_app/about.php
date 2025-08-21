<!DOCTYPE html>
<html lang="en" dir="ltr">
  <?php
  session_start();
  include("header.php");
  ?>

<!-- place head css style below header.php to overwrite styles set in header.php -->
  <head>
    <meta charset="utf-8">
    <title>OneStopRNAseq</title>
    <link rel="stylesheet" href="CSS/reset_stylesheet.css">
    <link rel="stylesheet" href="CSS/style_header.css">
    <link rel="stylesheet" href="CSS/style_about.css">
  </head>

  <body>
    <div class="main" style="width: 1090px; margin: auto;">
      <div id="about-div">
        <h2>Software and parameter settings used by OneStopRNAseq v1.0.0</h2>
        <div id="div-table">
          <table id="table-software">
            <tr>
              <th>Tools</th>
              <th>Version</th>
              <th>Parameter for users<br>(and default values)</th>
              <th>Parameters</th>
              <th>Link (reference)</th>
            </tr>

            <tr>
              <td>Snakemake</td>
              <td>5.17</td>
              <td>None</td>
              <td>
                snakemake -p -k --jobs 999
                <br>--use-envmodules
                <br>--use-singularity
                <br>--use-conda  --conda-prefix $PATH
                <br>--latency-wait 300
                <br>--ri --restart-times 1
                <br>--cluster 'bsub -q long -o lsf.log -R "rusage[mem={resources.mem_mb}]" -n {threads} -R span[hosts=1] -W 72:00'
              </td>
              <td>https://snakemake.readthedocs.io/en/stable/</td>
            </tr>

            <tr>
              <td>FastQC</td>
              <td>0.11.5</td>
              <td>None</td>
              <td>Default</td>
              <td>https://www.bioinformatics.babraham.ac.uk/<br>projects/fastqc/</td>
            </tr>

            <tr>
              <td>MultiQC</td>
              <td>1.6</td>
              <td>None</td>
              <td>Default</td>
              <td>https://multiqc.info<br>(Ewels et al., 2016)</td>
            </tr>

            <tr>
              <td>STAR</td>
              <td>2.7.5a</td>
              <td>Reference Genome<sup>1</sup></td>
              <td>
                STAR
                       <br>--runThreadN {threads}
                       <br>--genomeDir {INDEX}
                       <br>--sjdbGTFfile {gtf}
                       <br>--readFilesCommand zcat
                       <br>--readFilesIn {reads}
                       <br>--outFileNamePrefix {name}
                       <br>--outFilterType BySJout
                       <br>--outMultimapperOrder Random
                       <br>--outFilterMultimapNmax 200
                       <br>--alignSJoverhangMin 8
                       <br>--alignSJDBoverhangMin 3
                       <br>--outFilterMismatchNmax 999
                       <br>--outFilterMismatchNoverReadLmax 0.05
                       <br>--alignIntronMin 20
                       <br>--alignIntronMax 1000000
                       <br>--outFilterIntronMotifs RemoveNoncanonicalUnannotated
                       <br>--outSAMstrandField None
                       <br>--outSAMtype BAM Unsorted
                       <br>--quantMode GeneCounts
                       <br>--outReadsUnmapped Fastx
              </td>
              <td>https://github.com/alexdobin/STAR<br>(Dobin et al., 2013)</td>
            </tr>

            <tr>
              <td>QoRTs</td>
              <td>1.3.6</td>
              <td>None</td>
              <td>Default</td>
              <td>https://hartleys.github.io/QoRTs/<br>(Hartley & Mullikin, 2015)</td>
            </tr>

            <tr>
              <td>Samtools</td>
              <td>1.9</td>
              <td>None</td>
              <td>Default with more RAM and threads</td>
              <td>http://www.htslib.org/<br>(Li et al., 2009)</td>
            </tr>

            <tr>
              <td>featureCounts</td>
              <td>2.0.0</td>
              <td>strandness (auto)<br>MODE<sup>2</sup> (strict)</td>
              <td>MODE strict paired-end:
                  <br>-Q 20 --minOverlap 1
                  <br>--fracOverlap 0 -p -B -C
                  <br>
                  <br>MODE liberal paired-end:
                  <br>-M --primary -Q 0
                  <br>--minOverlap 1 --fracOverlap 0 -p
                  <br>
                  <br>MODE strict single-end:
                  <br>-Q 20 --minOverlap 1
                  <br>--fracOverlap 0
                  <br>
                  <br>MODE liberal single-end:
                  <br>-M --primary -Q 0
                  <br>--minOverlap 1 --fracOverlap 0
              </td>
              <td>http://bioinf.wehi.edu.au/featureCounts/<br>(Liao et al., 2014)</td>
            </tr>

            <tr>
              <td>SalmonTE</td>
              <td>0.4</td>
              <td>None</td>
              <td>python SalmonTE.py quant
                  <br>--reference={ref} --exprtype=count
                  <br>--num_threads={threads}
                  <br>{read1} {read2}
              </td>
              <td>https://github.com/LiuzLab/SalmonTE<br>(Jeong et al., 2018)</td>
            </tr>

            <tr>
              <td>DESeq2</td>
              <td>1.28.1</td>
              <td>MAX_FDR (0.05)
                  <br>MIN_LFC (0.585)
                  <br>cooksCutoff<sup>3</sup> (TRUE)
                  <br>independentFiltering<sup>4</sup> (FALSE)
              </td>
              <td>With batch effect:
                  <br>design = ~  0 + group + batch
                  <br>
                  <br>Without batch effect:
                  <br>design = ~  0 + group
              </td>
              <td>https://bioconductor.org/packages/release/<br>bioc/html/DESeq2.html<br>(Love et al., 2014)</td>
            </tr>

            <tr>
              <td>DEXSeq</td>
              <td>1.34.0</td>
              <td>None</td>
              <td>default</td>
              <td>https://bioconductor.org/packages/release/<br>bioc/html/DEXSeq.html<br>(Anders et al., 2012)</td>
            </tr>

            <tr>
              <td>rMATS</td>
              <td>4.1.0</td>
              <td>None</td>
              <td>python rmats.py
                  <br>--b1 b1.txt --b2 b2.txt
                  <br>--gtf {gtf} -t {type}
                  <br>--readLength {length}
                  <br>--variable-read-length
                  <br>--libType {strandness}
                  <br>--nthread {threads}
                  <br>--tstat {threads}
                  <br>--cstat 0.2
                  <br>--od output
                  <br>--tmp tmp
              </td>
              <td>http://rnaseq-mats.sourceforge.net/rmats4.1.0/<br>(Shen et al., 2014)</td>
            </tr>

            <tr>
              <td id="gsea">GSEA</td>
              <td>4.0.3</td>
              <td>NPLOTS<sup>5</sup> (100)</td>
              <td>gsea-cli.sh GSEAPreranked
                  <br>-gmx {db} -rpt_label {db}
                  <br>-rnk {rnk}
                  <br>-norm meandiv -nperm 1000
                  <br>-scoring_scheme classic
                  <br>-create_svgs {svg}
                  <br>-make_sets true
                  <br>-rnd_seed timestamp
                  <br>-zip_report false
                  <br>-set_max 15000 -set_min 15
                  <br>-plot_top_x {GSEA_NPLOTS}
                  <br>-out ./gsea/{contrast}
              </td>
              <td>https://www.gsea-msigdb.org/gsea/index.jsp<br>(Subramanian et al., 2005)</td>
            </tr>

            <tr>
              <td>deepTools</td>
              <td>3.1.3</td>
              <td>MODE (strict)</td>
              <td>MODE strict:
                <br>bamCoverage --bam {input.bam}
                <br>-o  {output}
                <br>--numberOfProcessors {threads}
                <br>--outFileFormat bigwig
                <br>--normalizeUsing CPM --binSize 10
                <br>--minMappingQuality 20
                <br>
                <br>MODE liberal:
                <br>bamCoverage --bam {input.bam}
                <br>-o  {output}
                <br>--numberOfProcessors {threads}
                <br>--outFileFormat bigwig
                <br>--normalizeUsing CPM --binSize 10
              </td>
              <td>https://deeptools.readthedocs.io/en/develop/index.html<br>(Ram et al., 2016)</td>
            </tr>

          </table>
        </div>

        <div id="avail-genomes" class="div-notes">
          <p class="note-title">1. Available reference genomes and annotations for users to select.</p>
          <table id="table2">
            <tr>
              <th>Species</th>
              <th>Genome</th>
              <th>Annotation</th>
            </tr>

            <tr>
              <td>Human</td>
              <td>hg38</td>
              <td>gencode.v34.primary_assembly</td>
            </tr>

            <tr>
              <td>Mouse</td>
              <td>mm10</td>
              <td>gencode.vM25.primary_assembly</td>
            </tr>

            <tr>
              <td>Worm (<i>C. elegans</i>)</td>
              <td>WBcel235</td>
              <td>WBcel235.90</td>
            </tr>

            <tr>
              <td>Yeast (<i>S. cerevisiae</i>)</td>
              <td>R64-1-1</td>
              <td>R64-1-1.90</td>
            </tr>

            <tr>
              <td>Fruit fly (<i>D. melanogaster</i>)</td>
              <td>BDGP6</td>
              <td>BDGP6.22.96</td>
            </tr>

            <tr>
              <td>Zebra fish (<i>D. rerio</i>)</td>
              <td>danRer11</td>
              <td>V4.3.2 (Lawson et al., 2020)</td>
            </tr>
          </table>
          <br>
        </div>

        <div class="div-notes">
          <div class="div-note">
            <p class="note-title">2. The MODE parameter in featureCounts: default to strict. The corresponding parameter in the web interface is “ Include only uniquely mapped reads (Yes)”.</p>
            <p class="p-about">
              strict: only uniquely mapped reads are included in the gene quantification.<br>
              liberal: reads that are mapped equally well to multiple locations on the genome will also be quantified and assigned to one of the locations randomly. This setting is useful if you know some of the genes of your interest have multiple copies on the genome, e.g. histone genes.
            </p>
          </div>

          <div class="div-note">
            <p class="note-title">3. The cooksCutoff parameter in DEseq2: default to TRUE.</p>
            <p class="p-about">
              Source: https://bioconductor.org/packages/release/bioc/vignettes/DESeq2/inst/doc/DESeq2.html
            </p>
            <p class="p-about">
              TRUE: The p values and adjusted p values are set to NA for genes that contain a Cook’s distance above a cutoff for samples which have at least three replicates. Cook’s distance measures the magnitude of the influence of a single sample on the fitted coefficients for a gene, and a large value of Cook’s distance indicates an outlier count. For more detailed information, please refer to the section “Approach to count outliers“ at https://bioconductor.org/packages/release/bioc/vignettes/DESeq2/inst/doc/DESeq2.html<br>
              FALSE: No genes will be flagged with NA p values or adjusted p values because of a large Cook’s distance.
            </p>
          </div>

          <div class="div-note">
            <p class="note-title">4. The independentFilter parameter in DESeq2: default to FALSE.</p>
            <p class="p-about">
              Source: https://bioconductor.org/packages/release/bioc/vignettes/DESeq2/inst/doc/DESeq2.html#independent-filtering-of-results
            </p>
            <p class="p-about">
              TURE: Exclude those tests that have very little chance of showing significant evidence using test statistic independent filtering statistics such as the mean of normalized counts. This will result in increased detection power at the same experiment-wide type I error. For more detailed information, please refer to https://bioconductor.org/packages/release/bioc/vignettes/DESeq2/inst/doc/DESeq2.html#independent-filtering-of-results.<br>
              FALSE: No independent filtering will be performed.
            </p>
          </div>

          <div id="gsea-note" class="div-note">
            <p class="note-title">5. The NPLOTS parameter in GSEA: default to 100. The corresponding parameter in the web interface is “Please specify the number of top gene sets to be plotted (100)”.</p>
            <p class="p-about">Number of top gene sets (ranked by p-value) for which the enrichment plots will be created. For more information on available gene sets, please refer to https://www.gsea-msigdb.org/gsea/msigdb. An example of enrichment plot is available at https://www.gsea-msigdb.org/gsea/doc/GSEAUserGuideTEXT.fld/image009.jpg. To properly interpret the GSEA results, please refer to the section “Interpreting GSEA Results“ at  https://www.gsea-msigdb.org/gsea/doc/GSEAUserGuideFrame.html.</p>
            <p class="p-about"><span style="font-weight: 700">Details of gene sets.</span> Provides the following information for each of the analyzed gene sets and its leading edge subset:</p>
            <p class="p-about">&nbsp;&nbsp;&nbsp;<img src="images/small_black_square.svg" style="width: 1rem">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;# members. Number of genes in the gene set.</p>
            <p class="p-about">&nbsp;&nbsp;&nbsp;<img src="images/small_black_square.svg" style="width: 1rem">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;# members in signal. Number of genes in the leading edge subset.</p>
            <p class="p-about">&nbsp;&nbsp;&nbsp;<img src="images/small_black_square.svg" style="width: 1rem">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tag %. The percentage of gene hits before (for positive ES) or after (for negative ES) the peak in the running enrichment score. This gives an indication of the percentage of genes contributing to the enrichment score.</p>
            <p class="p-about">&nbsp;&nbsp;&nbsp;<img src="images/small_black_square.svg" style="width: 1rem">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;List %. The percentage of genes in the ranked gene list before (for positive ES) or after (for negative ES) the peak in the running enrichment score. This gives an indication of where in the list the enrichment score is attained.</p>
            <p class="p-about">&nbsp;&nbsp;&nbsp;<img src="images/small_black_square.svg" style="width: 1rem">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signal strength. The enrichment signal strength that combines the two previous statistics:</p>
            <p class="p-about">where N is the number of genes in the list and Nh is the number of genes in the gene set. If the gene set is entirely within the first Nh positions in the list, then the signal strength is maximal or 100%. If the gene set is spread throughout the list, then the signal strength decreases towards 0%.</p>
          </div>

        </div>

        <div class="div-ref">
          <h2>References</h2>
          <p class="p-ref">Li, R.; Hu, K.; Liu, H.; Green, M.R.; Zhu, L.J. OneStopRNAseq: A Web Application for Comprehensive and Efficient Analyses of RNA-Seq Data. Genes 2020, 11, 1165. https://doi.org/10.3390/genes11101165</p>
          <p class="p-ref">Anders, S., Reyes, A., & Huber, W. (2012). Detecting differential usage of exons from RNA-seq data. Genome Research, 22(10), 2008–2017. https://doi.org/10.1101/gr.133744.111</p>
          <p class="p-ref">Dobin, A., Davis, C. A., Schlesinger, F., Drenkow, J., Zaleski, C., Jha, S., Batut, P., Chaisson, M., & Gingeras, T. R. (2013). STAR: Ultrafast universal RNA-seq aligner. Bioinformatics. https://doi.org/10.1093/bioinformatics/bts635</p>
          <p class="p-ref">Ewels, P., Magnusson, M., Lundin, S., & Käller, M. (2016). MultiQC: Summarize analysis results for multiple tools and samples in a single report. Bioinformatics. https://doi.org/10.1093/bioinformatics/btw354</p>
          <p class="p-ref">Hartley, S. W., & Mullikin, J. C. (2015). QoRTs: A comprehensive toolset for quality control and data processing of RNA-Seq experiments. BMC Bioinformatics. https://doi.org/10.1186/s12859-015-0670-5</p>
          <p class="p-ref">Jeong, H. H., Yalamanchili, H. K., Guo, C., Shulman, J. M., & Liu, Z. (2018). An ultra-fast and scalable quantification pipeline for transposable elements from next generation sequencing data. Pacific Symposium on Biocomputing, 0(212669), 168–179. https://doi.org/10.1142/9789813235533_0016</p>
          <p class="p-ref">Li, H., Handsaker, B., Wysoker, A., Fennell, T., Ruan, J., Homer, N., Marth, G., Abecasis, G., & Durbin, R. (2009). The Sequence Alignment/Map format and SAMtools. Bioinformatics. https://doi.org/10.1093/bioinformatics/btp352</p>
          <p class="p-ref">Liao, Y., Smyth, G. K., & Shi, W. (2014). FeatureCounts: An efficient general purpose program for assigning sequence reads to genomic features. Bioinformatics. https://doi.org/10.1093/bioinformatics/btt656</p>
          <p class="p-ref">Love, M. I., Huber, W., Anders, S., Love, M. I., Huber, W., & Anders, S. (2014). Moderated estimation of fold change and dispersion for RNA-Seq data with DESeq2 Moderated estimation of fold change and dispersion for RNA-Seq data with DESeq2.</p>
          <p class="p-ref">Shen, S., Park, J. W., Lu, Z. X., Lin, L., Henry, M. D., Wu, Y. N., Zhou, Q., & Xing, Y. (2014). rMATS: Robust and flexible detection of differential alternative splicing from replicate RNA-Seq data. Proceedings of the National Academy of Sciences of the United States of America. https://doi.org/10.1073/pnas.1419161111</p>
          <p class="p-ref">Subramanian, A., Tamayo, P., Mootha, V. K., Mukherjee, S., Ebert, B. L., Gillette, M. A., Paulovich, A., Pomeroy, S. L., Golub, T. R., Lander, E. S., & Mesirov, J. P. (2005). Gene set enrichment analysis: A knowledge-based approach for interpreting genome-wide expression profiles. Proceedings of the National Academy of Sciences. https://doi.org/10.1073/pnas.0506580102</p>
          <p class="p-ref">Ou J, Liu H, Nirala NK, Stukalov A, Acharya U, Green MR, et al. (2020) dagLogo: An R/Bioconductor package for identifying and visualizing differential amino acid group usage in proteomics data. PLoS ONE 15(11): e0242030. https://doi.org/10.1371/journal.pone.0242030</p>
        </div>

        <div class="div-release">
          <h2>Release Notes</h2>
          <h3 style="font-size: 28px">Release 1.0.0 (09/16/2020)</h3>
          <a style="font-size: 25px;" href="documents/table_s2.pdf" target="_blank">Software and parameter settings used by OneStopRNAseq v1.0.0</a>
        </div>
      </div>
    </div>

    <?php include('footer.html'); ?> <!-- This old fashioned server-side php code turns out to be good and easy for inserting html pages. -->


  </body>

  <!-- <footer>
    <div id="footer-div1">
      <p style="padding:13px 20px;color:white;font-size:14px;">This is an official page of the University of Massachusetts Medical School</p>
      <p style="padding:5px 20px;color:white;font-size:13px;">Molecular, Cell and Cancer Biology (MCCB) • 364 Plantation Street Worcester, Massachusetts 01605<p class="p-about">
      <p style="padding:5px 20px;color:white;font-size:13px;"><strong>Questions or Comments?</strong> Email: MCCBweb@umassmed.edu Phone: 508-856-8989</p>
    </div>
    <div id="footer-div2">
      <img src="images/umms_logo.jpg" alt="">
    </div>
  </footer> -->

</html>
