# A docker image containing miniconda3 and cellrank built on top of Xenial (Ubuntu-16.04)
**Docker image**: docker push hukai916/miniconda3_cellrank:0.1
## Of note, for cellrank to properly install, must use `python<3.10` and `numpy<=1.24.0`, also, seems the petsc4py package order is to concern too: https://bitbucket.org/petsc/petsc4py/issues/132/attributeerror-module-petsc-has-no, therefore, use `conda install -c conda-forge petsc4py` before installing cellrank

## you can also create a conda env with `conda env create -f env.yml`.
