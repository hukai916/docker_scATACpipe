import pytest

def pytest_addoption(parser):
    parser.addoption("--docker_tag", action="store", help="The tag name that \
            will be used to invoke the docker container")
    parser.addoption("--rel_dir", action="store", help="A directory to use as \
            the relative starting point for all paths in the tests")
    parser.addoption("--genome_root", action="store", help="The root of the genomes \
            directory", default="/genomes/")
    parser.addoption("--test_cases_root", action="store", help="The root of the \
            test cases directory", default="/atac-test-data/")
    parser.addoption("--use_case", action="append", help="Use cases: minimal, \
            typical, and large.")

@pytest.fixture
def docker_tag(request):
    return request.config.getoption("--docker_tag")

@pytest.fixture
def rel_dir(request):
    return request.config.getoption("--rel_dir")

@pytest.fixture
def genome_root(request):
    return request.config.getoption("--genome_root")

@pytest.fixture
def test_cases_root(request):
    return request.config.getoption("--test_cases_root")

def pytest_generate_tests(metafunc):
    if 'use_case' in metafunc.fixturenames:
        metafunc.parametrize("use_case",
                            metafunc.config.getoption('use_case'))