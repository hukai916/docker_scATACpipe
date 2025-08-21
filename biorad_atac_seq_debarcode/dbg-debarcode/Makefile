# Build a docker container, stage and build type can be specified
stage ?= dev
version ?= v0.0.1
mkfile_path := $(abspath $(lastword $(MAKEFILE_LIST)))
test_cases_root ?= /test_cases/
genome_root ?= /genomes/
container_base_name := $(notdir $(patsubst %/,%,$(dir $(mkfile_path))))
lower_container_name := $(shell echo $(container_base_name) | tr A-Z a-z)
docker_tag := bioraddbg/$(lower_container_name):$(stage)

build:
	docker build -f Dockerfile . -t $(docker_tag) --build-arg IMAGE_NAME=$(docker_tag) --build-arg SOURCE_COMMIT=$(shell git rev-parse HEAD) --build-arg SOURCE_BRANCH=$(shell git branch | grep \* | cut -d ' ' -f2 | tr -d '()')

test_minimal: build
	echo "Running Minimal Tests" && \
		pytest --docker_tag $(docker_tag) --rel_dir $(CURDIR) --genome_root $(genome_root) --test_cases_root $(test_cases_root) --ignore=bap_debarcode/test_debarcoder.py --use_case="minimal" 2>&1 | tee $(CURDIR)/test/result_minimal.txt || true

test_typical: build
	echo "Running Typical Tests" && \
		pytest --docker_tag $(docker_tag) --rel_dir $(CURDIR) --genome_root $(genome_root) --test_cases_root $(test_cases_root) --ignore=bap_debarcode/test_debarcoder.py --use_case="typical" 2>&1 | tee $(CURDIR)/test/result_typical.txt || true

test_large: build
	echo "Running Large Tests" && \
		pytest --docker_tag $(docker_tag) --rel_dir $(CURDIR) --genome_root $(genome_root) --test_cases_root $(test_cases_root) --ignore=bap_debarcode/test_debarcoder.py --use_case="large" 2>&1 | tee $(CURDIR)/test/result_large.txt || true

git_tag:
	git tag $(version) && git push origin $(version)

push: build
	bash ./tag.sh $(docker_tag) $(version)
