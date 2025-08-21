Build and Test
=====
The containers are built using make. The easiest way to build them is from the
top level by simply using `make`. 

Additionally you may run tests for all the containers in a specific use case with `make test_$(use_case)`.
Acceptable use cases are `minimal`, `typical`, and `large`. 
The test results are stored in a `result_$(use_case).txt` file within the test directory of each component. 

There are three variables that can be passed to make:`test_cases_root`, `genome_root`, 
`stage`. `test_cases_root` is the path for tests to use to access the root of the test cases directory.
`genome_root` is the path for tests to use to access the root of the genomes directory. `build_type` specifies what environment this container is meant for
(dev, prod, etc). It is appended to the container name, which is built up as
`bio-rad-atac-seq-debarcode-bap-$(stage)`.

Build and Test Requirements
========

- Docker must be installed and in your path
- pytest and plumbum installed in a python3 env
- The genomes directory must be available on your system
- The test cases directory must be available on your system

```sh
# Virtualenv needed for testing
python3 -m venv ./pytest_venv
source ./pytest_venv/bin/activate
pip install --upgrade pip setuptools
pip install -U pytest plumbum
```

*genomes*

Download from AWS

*test cases*

Download from AWS