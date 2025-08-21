import pytest
from plumbum import local
import shutil

@pytest.mark.parametrize("input_genome", ['hg19','mm10','hg19-mm10'])
def test_container_exit_zero(rel_dir, test_cases_root, docker_tag, input_genome, use_case):
    shutil.rmtree("{}/test/test_files:/output".format(rel_dir), ignore_errors = True)
    test_file_mnt = test_cases_root+"/"+input_genome+"/"+use_case+":/data/"
    out_file_mnt = "{}/test/test_files:/output".format(rel_dir)
    docker = local.get('docker')
    cmd = ["run",
             "--rm",
             "-v", test_file_mnt,
             "-v", out_file_mnt,
             docker_tag,
             "-i", "/data/raw_fastq",
             "-o", "/output/" + docker_tag + "-" + input_genome + "-" + use_case]
    result = docker.run(cmd)
    print(result[1], result[2])
    assert result[0] == 0

def test_container_no_args(docker_tag):
    docker = local.get('docker')
    cmd = ["run",
             "--rm",
             docker_tag]
    result = docker.run(cmd, retcode=1)
    print(result[1])
    assert result[0] == 1
    assert result[1].splitlines()[0] == "No input directory selected."

@pytest.mark.parametrize("input_genome", ['hg19','mm10','hg19-mm10'])
def test_container_no_input_dir_given(test_cases_root, docker_tag, input_genome, use_case):
    docker = local.get('docker')
    test_file_mnt = test_cases_root+"/"+input_genome+"/"+use_case+":/data/"
    cmd = ["run",
            "--rm",
            "-v", test_file_mnt,
             docker_tag,
             "-o", "/data/outputs"]
    result = docker.run(cmd, retcode=1)
    print(result[1])
    assert result[0] == 1
    assert result[1].splitlines()[0] == "No input directory selected."

@pytest.mark.parametrize("input_genome", ['hg19','mm10','hg19-mm10'])
def test_container_input_dir_nonexistent(test_cases_root, docker_tag, input_genome, use_case):
    docker = local.get('docker')
    test_file_mnt = test_cases_root+"/"+input_genome+"/"+use_case+":/data/"
    cmd = ["run",
            "--rm",
            "-v", test_file_mnt,
             docker_tag,
             "-i", "/data/non_existent_dir/"
             "-o", "/data/output"]
    result = docker.run(cmd, retcode=1)
    print(result[1])
    assert result[0] == 1
    assert result[1].splitlines()[0] == "Input directory does not exist -- provide a directory with fastq files."

@pytest.mark.parametrize("input_genome", ['hg19','mm10','hg19-mm10'])
def test_container_output_dir_exists(test_cases_root, docker_tag, input_genome, use_case):
    docker = local.get('docker')
    test_file_mnt = test_cases_root+"/"+input_genome+"/"+use_case+":/data/"
    cmd = ["run",
            "--rm",
            "-v", test_file_mnt,
             docker_tag,
             "-i", "/data/raw_fastq/",
             "-o", "/data/"]
    result = docker.run(cmd, retcode=1)
    print(result[1])
    assert result[0] == 1

@pytest.mark.parametrize("input_genome", ['hg19','mm10','hg19-mm10'])
def test_container_input_has_no_fastqs(test_cases_root, docker_tag, input_genome, use_case):
    docker = local.get('docker')
    test_file_mnt = test_cases_root+"/"+input_genome+"/"+use_case+":/data/"
    cmd = ["run",
            "--rm",
            "-v", test_file_mnt,
             docker_tag,
             "-i", "/data/",
             "-o", "/data/output"]
    result = docker.run(cmd, retcode=1)
    print(result[1])
    assert result[0] == 1
    assert result[1].splitlines()[0] == "Input directory has no FASTQ files."
