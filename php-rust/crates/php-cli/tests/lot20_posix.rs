//! S-195, lot 20: ext/posix functions and constants
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn px_groups() {
    check(r##"$g = posix_getgroups(); var_dump(is_array($g), array_is_list($g), in_array(posix_getgid(), $g), is_int($g[0]));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn px_pgid() {
    check(r##"var_dump(posix_getpgid(0) === posix_getpgrp(), posix_getpgid(posix_getpid()) === posix_getpgrp(), posix_getsid(0) > 0, posix_getpgid(999999), posix_get_last_error(), posix_strerror(posix_get_last_error()));"##, r##"bool(true)
bool(true)
bool(true)
bool(false)
int(3)
string(15) "No such process""##, 0);
}

#[test]
fn px_pgid_err() {
    check(r##"foreach ([["posix_setpgid", [-1, 0]], ["posix_setpgid", [0, -5]], ["posix_getsid", [-1]], ["posix_getsid", [PHP_INT_MAX]], ["posix_setpgid", [PHP_INT_MAX, 0]]] as [$f, $a]) { try { var_dump($f(...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ValueError: posix_setpgid(): Argument #1 ($process_id) must be between 0 and 2147483647
ValueError: posix_setpgid(): Argument #2 ($process_group_id) must be between 0 and 2147483647
ValueError: posix_getsid(): Argument #1 ($process_id) must be between 0 and 2147483647
ValueError: posix_getsid(): Argument #1 ($process_id) must be between 0 and 2147483647
ValueError: posix_setpgid(): Argument #1 ($process_id) must be between 0 and 2147483647"##, 0);
}

#[test]
fn px_setid() {
    check(r##"var_dump(posix_setuid(posix_getuid()), posix_setgid(posix_getgid()), posix_seteuid(posix_geteuid()), posix_setegid(posix_getegid())); var_dump(@posix_setuid(0), posix_get_last_error(), posix_errno(), posix_strerror(posix_errno()));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
int(1)
int(1)
string(23) "Operation not permitted""##, 0);
}

#[test]
fn px_uname() {
    check(r##"$u = posix_uname(); var_dump(array_keys($u), $u["sysname"] === php_uname("s"), $u["machine"] === php_uname("m"), $u["release"] === php_uname("r"), $u["nodename"] === php_uname("n"));"##, r##"array(5) {
  [0]=>
  string(7) "sysname"
  [1]=>
  string(8) "nodename"
  [2]=>
  string(7) "release"
  [3]=>
  string(7) "version"
  [4]=>
  string(7) "machine"
}
bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn px_times() {
    check(r##"$t = posix_times(); var_dump(array_keys($t), array_map("is_int", $t));"##, r##"array(5) {
  [0]=>
  string(5) "ticks"
  [1]=>
  string(5) "utime"
  [2]=>
  string(5) "stime"
  [3]=>
  string(6) "cutime"
  [4]=>
  string(6) "cstime"
}
array(5) {
  ["ticks"]=>
  bool(true)
  ["utime"]=>
  bool(true)
  ["stime"]=>
  bool(true)
  ["cutime"]=>
  bool(true)
  ["cstime"]=>
  bool(true)
}"##, 0);
}

#[test]
fn px_ctermid() {
    check(r##"var_dump(posix_ctermid());"##, r##"string(8) "/dev/tty""##, 0);
}

#[test]
fn px_tty_c() {
    check(r##"var_dump(posix_isatty("x")); var_dump(posix_ttyname("x")); var_dump(posix_isatty([])); var_dump(posix_isatty(1.0), posix_isatty("3"), posix_isatty(true), posix_isatty(null));"##, r##"Warning: posix_isatty(): Argument #1 ($file_descriptor) must be of type int|resource, string given in Command line code on line 1
bool(false)

Warning: posix_ttyname(): Argument #1 ($file_descriptor) must be of type int|resource, string given in Command line code on line 1
bool(false)

Warning: posix_isatty(): Argument #1 ($file_descriptor) must be of type int|resource, array given in Command line code on line 1
bool(false)

Deprecated: posix_isatty(): Passing null to parameter #1 ($file_descriptor) of type int is deprecated in Command line code on line 1
bool(false)
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn px_tty_d() {
    check(r##"$f = fopen(__FILE__ === "Command line code" ? "/etc/hosts" : __FILE__, "r"); var_dump(posix_isatty($f), posix_ttyname($f)); $m = fopen("php://memory", "r+"); var_dump(posix_isatty($m), posix_ttyname($m)); var_dump(posix_isatty(PHP_INT_MAX));"##, r##"bool(false)
bool(false)

Warning: posix_isatty(): Could not use stream of type 'MEMORY' in Command line code on line 1

Warning: posix_ttyname(): Could not use stream of type 'MEMORY' in Command line code on line 1
bool(false)
bool(false)

Warning: posix_isatty(): Argument #1 ($file_descriptor) must be between 0 and 2147483647 in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn px_tty_e() {
    check(r##"$t = fopen("php://temp", "r+"); var_dump(posix_isatty($t)); var_dump(posix_fpathconf($t, POSIX_PC_PATH_MAX));"##, r##"Warning: posix_isatty(): Could not use stream of type 'TEMP' in Command line code on line 1
bool(false)

Warning: posix_fpathconf(): Could not use stream of type 'TEMP' in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn px_mkfifo() {
    check(r##"$p = sys_get_temp_dir() . "/phpr_fifo_" . getmypid(); @unlink($p); var_dump(posix_mkfifo($p, 0600), filetype($p), posix_mkfifo($p, 0600), posix_get_last_error() === 17, posix_strerror(17)); unlink($p);"##, r##"bool(true)
string(4) "fifo"
bool(false)
bool(true)
string(11) "File exists""##, 0);
}

#[test]
fn px_mknod() {
    check(r##"$p = sys_get_temp_dir() . "/phpr_nod_" . getmypid(); @unlink($p); var_dump(posix_mknod($p, POSIX_S_IFIFO | 0600), filetype($p)); unlink($p); try { posix_mknod($p, POSIX_S_IFCHR | 0600); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(@posix_mknod($p, POSIX_S_IFCHR | 0600, 1, 3), posix_get_last_error() > 0); var_dump(posix_mknod("/nonexistent_dir_x/y", POSIX_S_IFREG | 0600), posix_get_last_error());"##, r##"bool(true)
string(4) "fifo"
ValueError: posix_mknod(): Argument #3 ($major) cannot be 0 for the POSIX_S_IFCHR and POSIX_S_IFBLK modes
bool(false)
bool(true)
bool(false)
int(1)"##, 0);
}

#[test]
fn px_access() {
    check(r##"var_dump(posix_access("/etc/hosts"), posix_access("/etc/hosts", POSIX_R_OK), posix_access("/etc/hosts", POSIX_W_OK), posix_get_last_error(), posix_access("/nope/x", POSIX_F_OK), posix_get_last_error(), posix_access("", POSIX_F_OK), posix_access("/bin/ls", POSIX_X_OK | POSIX_R_OK));"##, r##"bool(true)
bool(true)
bool(false)
int(13)
bool(false)
int(2)
bool(false)
bool(true)"##, 0);
}

#[test]
fn px_strerror() {
    check(r##"foreach ([0, 1, 2, 13, 22, 9999, -1] as $e) echo posix_strerror($e), "\n"; var_dump(posix_get_last_error());"##, r##"Undefined error: 0
Operation not permitted
No such file or directory
Permission denied
Invalid argument
Unknown error: 9999
Unknown error: -1
int(0)"##, 0);
}

#[test]
fn px_initgroups() {
    check(r##"var_dump(posix_initgroups("", 0), @posix_initgroups("no_such_user_xyz", 12345));"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn px_consts() {
    check(r##"foreach (["POSIX_F_OK","POSIX_S_IFSOCK","POSIX_RLIMIT_INFINITY","POSIX_SC_OPEN_MAX","POSIX_PC_SYMLINK_MAX","WNOHANG","WUNTRACED","PRIO_PROCESS","PCNTL_EINTR","PCNTL_EUSERS","SIGIOT","SIGBABY","P_PGID","WCONTINUED"] as $c) echo $c, "=", constant($c), "\n"; var_dump(count(array_filter(array_keys(get_defined_constants(true)["posix"]), fn($k) => true)), count(get_defined_constants(true)["pcntl"]));"##, r##"POSIX_F_OK=0
POSIX_S_IFSOCK=49152
POSIX_RLIMIT_INFINITY=9223372036854775807
POSIX_SC_OPEN_MAX=5
POSIX_PC_SYMLINK_MAX=24
WNOHANG=1
WUNTRACED=2
PRIO_PROCESS=0
PCNTL_EINTR=4
PCNTL_EUSERS=68
SIGIOT=6
SIGBABY=12
P_PGID=2
WCONTINUED=16
int(37)
int(74)"##, 0);
}

#[test]
fn px_argc() {
    check(r##"foreach (["posix_getuid" => [1], "posix_setuid" => [], "posix_setpgid" => [1], "posix_access" => [], "posix_getpwnam" => [[]], "posix_getpwuid" => ["x"], "posix_mkfifo" => ["a"], "posix_strerror" => [null]] as $f => $a) { try { @$f(...$a); echo "$f ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ArgumentCountError: posix_getuid() expects exactly 0 arguments, 1 given
ArgumentCountError: posix_setuid() expects exactly 1 argument, 0 given
ArgumentCountError: posix_setpgid() expects exactly 2 arguments, 1 given
ArgumentCountError: posix_access() expects at least 1 argument, 0 given
TypeError: posix_getpwnam(): Argument #1 ($username) must be of type string, array given
TypeError: posix_getpwuid(): Argument #1 ($user_id) must be of type int, string given
ArgumentCountError: posix_mkfifo() expects exactly 2 arguments, 1 given
posix_strerror ok"##, 0);
}

#[test]
fn px_funcs() {
    check(r##"var_dump(get_extension_funcs("posix"));"##, r##"array(40) {
  [0]=>
  string(10) "posix_kill"
  [1]=>
  string(12) "posix_getpid"
  [2]=>
  string(13) "posix_getppid"
  [3]=>
  string(12) "posix_getuid"
  [4]=>
  string(12) "posix_setuid"
  [5]=>
  string(13) "posix_geteuid"
  [6]=>
  string(13) "posix_seteuid"
  [7]=>
  string(12) "posix_getgid"
  [8]=>
  string(12) "posix_setgid"
  [9]=>
  string(13) "posix_getegid"
  [10]=>
  string(13) "posix_setegid"
  [11]=>
  string(15) "posix_getgroups"
  [12]=>
  string(14) "posix_getlogin"
  [13]=>
  string(13) "posix_getpgrp"
  [14]=>
  string(12) "posix_setsid"
  [15]=>
  string(13) "posix_setpgid"
  [16]=>
  string(13) "posix_getpgid"
  [17]=>
  string(12) "posix_getsid"
  [18]=>
  string(11) "posix_uname"
  [19]=>
  string(11) "posix_times"
  [20]=>
  string(13) "posix_ctermid"
  [21]=>
  string(13) "posix_ttyname"
  [22]=>
  string(12) "posix_isatty"
  [23]=>
  string(12) "posix_getcwd"
  [24]=>
  string(12) "posix_mkfifo"
  [25]=>
  string(11) "posix_mknod"
  [26]=>
  string(12) "posix_access"
  [27]=>
  string(14) "posix_getgrnam"
  [28]=>
  string(14) "posix_getgrgid"
  [29]=>
  string(14) "posix_getpwnam"
  [30]=>
  string(14) "posix_getpwuid"
  [31]=>
  string(15) "posix_getrlimit"
  [32]=>
  string(15) "posix_setrlimit"
  [33]=>
  string(20) "posix_get_last_error"
  [34]=>
  string(11) "posix_errno"
  [35]=>
  string(14) "posix_strerror"
  [36]=>
  string(16) "posix_initgroups"
  [37]=>
  string(13) "posix_sysconf"
  [38]=>
  string(14) "posix_pathconf"
  [39]=>
  string(15) "posix_fpathconf"
}"##, 0);
}

#[test]
fn px_kill() {
    check(r##"var_dump(posix_kill(999999, 0), posix_get_last_error(), posix_strerror(posix_get_last_error())); try { posix_kill(PHP_INT_MAX, 0); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"bool(false)
int(3)
string(15) "No such process"
ValueError: posix_kill(): Argument #1 ($process_id) must be between 2147483648 and 2147483647"##, 0);
}

#[test]
fn px_nul() {
    check(r##"foreach (["posix_access", "posix_mkfifo", "posix_pathconf", "posix_getpwnam", "posix_getgrnam"] as $f) { try { var_dump(@$f("a\0b", 0)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ValueError: posix_access(): Argument #1 ($filename) must not contain any null bytes
ValueError: posix_mkfifo(): Argument #1 ($filename) must not contain any null bytes
ValueError: posix_pathconf(): Argument #1 ($path) must not contain any null bytes
ArgumentCountError: posix_getpwnam() expects exactly 1 argument, 2 given
ArgumentCountError: posix_getgrnam() expects exactly 1 argument, 2 given"##, 0);
}
