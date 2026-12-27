//! S-195, lot 20: ext/pcntl process functions (fork, exec, wait, alarm, priority), the sleep family under signals
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn pc_fork_a() {
    check(r##"$p = pcntl_fork(); if ($p === 0) { echo "child\n"; exit(7); } $r = pcntl_waitpid($p, $st); var_dump($r === $p, pcntl_wifexited($st), pcntl_wexitstatus($st), pcntl_wifsignaled($st), pcntl_wifstopped($st), $st);"##, r##"child
bool(true)
bool(true)
int(7)
bool(false)
bool(false)
int(1792)"##, 0);
}

#[test]
fn pc_fork_b() {
    check(r##"$p = pcntl_fork(); if ($p === 0) { posix_kill(posix_getpid(), SIGKILL); sleep(5); exit(0); } $r = pcntl_wait($st, 0, $ru); var_dump($r === $p, pcntl_wifexited($st), pcntl_wifsignaled($st), pcntl_wtermsig($st), $st, array_keys($ru), count($ru));"##, r##"bool(true)
bool(false)
bool(true)
int(9)
int(9)
array(17) {
  [0]=>
  string(10) "ru_oublock"
  [1]=>
  string(10) "ru_inblock"
  [2]=>
  string(9) "ru_msgsnd"
  [3]=>
  string(9) "ru_msgrcv"
  [4]=>
  string(9) "ru_maxrss"
  [5]=>
  string(8) "ru_ixrss"
  [6]=>
  string(8) "ru_idrss"
  [7]=>
  string(9) "ru_minflt"
  [8]=>
  string(9) "ru_majflt"
  [9]=>
  string(11) "ru_nsignals"
  [10]=>
  string(8) "ru_nvcsw"
  [11]=>
  string(9) "ru_nivcsw"
  [12]=>
  string(8) "ru_nswap"
  [13]=>
  string(16) "ru_utime.tv_usec"
  [14]=>
  string(15) "ru_utime.tv_sec"
  [15]=>
  string(16) "ru_stime.tv_usec"
  [16]=>
  string(15) "ru_stime.tv_sec"
}
int(17)"##, 0);
}

#[test]
fn pc_fork_c() {
    check(r##"var_dump(pcntl_wait($st), $st, pcntl_get_last_error(), pcntl_errno() === PCNTL_ECHILD, pcntl_strerror(pcntl_get_last_error())); var_dump(pcntl_waitpid(-1, $s2, WNOHANG, $ru), $s2, $ru);"##, r##"int(-1)
int(0)
int(10)
bool(true)
string(18) "No child processes"
int(-1)
int(0)
array(0) {
}"##, 0);
}

#[test]
fn pc_fork_d() {
    check(r##"$p = pcntl_fork(); if ($p === 0) { exit(3); } var_dump(pcntl_waitid(P_PID, $p, $info, WEXITED)); unset($info["uid"]); var_dump($info["pid"] === $p); unset($info["pid"]); var_dump($info); var_dump(pcntl_waitid(P_PID, $p, $i2), pcntl_get_last_error());"##, r##"bool(true)
bool(true)
array(4) {
  ["signo"]=>
  int(20)
  ["errno"]=>
  int(0)
  ["code"]=>
  int(1)
  ["status"]=>
  int(3)
}
bool(false)
int(10)"##, 0);
}

#[test]
fn pc_fork_e() {
    check(r##"echo "before\n"; $p = pcntl_fork(); if ($p) { pcntl_waitpid($p, $s); echo "parent ", pcntl_wexitstatus($s), "\n"; } else { echo "child\n"; exit(0); }"##, r##"before
child
parent 0"##, 0);
}

#[test]
fn pc_fork_f() {
    check(r##"ob_start(); echo "buf\n"; $p = pcntl_fork(); if ($p) { pcntl_waitpid($p, $s); echo "parent\n"; } else { echo "child\n"; exit(0); }"##, r##"buf
child
buf
parent"##, 0);
}

#[test]
fn pc_exec_a() {
    check(r##"echo "pre\n"; pcntl_exec("/bin/echo", ["a", "b c", 3]);"##, r##"pre
a b c 3"##, 0);
}

#[test]
fn pc_exec_b() {
    check(r##"pcntl_exec("/usr/bin/env", [], ["FOO" => "bar", 5 => "x"]);"##, r##"FOO=bar
5=x"##, 0);
}

#[test]
fn pc_exec_c() {
    check(r##"var_dump(pcntl_exec("/nonexistent/x")); var_dump(pcntl_get_last_error());"##, r##"Warning: pcntl_exec(): Error has occurred: (errno 2) No such file or directory in Command line code on line 1
bool(false)
int(2)"##, 0);
}

#[test]
fn pc_exec_d() {
    check(r##"foreach ([["a\0b"], ["/bin/echo", ["x\0y"]], ["/bin/echo", [], ["a" => "b\0c"]], ["/bin/echo", [], ["a\0x" => "b"]]] as $a) { try { pcntl_exec(...$a); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ValueError: pcntl_exec(): Argument #1 ($path) must not contain any null bytes
ValueError: pcntl_exec(): Argument #2 ($args) individual argument must not contain null bytes
ValueError: pcntl_exec(): Argument #3 ($env_vars) value for environment variable must not contain null bytes
ValueError: pcntl_exec(): Argument #3 ($env_vars) name for environment variable must not contain null bytes"##, 0);
}

#[test]
fn pc_exec_e() {
    check(r##"var_dump(pcntl_exec("/etc/hosts"));"##, r##"Warning: pcntl_exec(): Error has occurred: (errno 13) Permission denied in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn pc_alarm_a() {
    check(r##"var_dump(pcntl_alarm(5), pcntl_alarm(0), pcntl_alarm(0));"##, r##"int(0)
int(5)
int(0)"##, 0);
}

#[test]
fn pc_wmac() {
    check(r##"foreach ([0, 256, 9, 0x7f, 0x137f, 0xff00, 0x8b, -1, 0x13 << 8 | 0x7f] as $s) echo $s, ": ", (int)pcntl_wifexited($s), (int)pcntl_wifsignaled($s), (int)pcntl_wifstopped($s), (int)pcntl_wifcontinued($s), " ", pcntl_wexitstatus($s), " ", pcntl_wtermsig($s), " ", pcntl_wstopsig($s), "\n";"##, r##"0: 1000 0 0 0
256: 1000 1 0 1
9: 0100 0 9 0
127: 0010 0 127 0
4991: 0001 19 127 19
65280: 1000 255 0 255
139: 0100 0 11 0
-1: 0010 255 127 -1
4991: 0001 19 127 19"##, 0);
}

#[test]
fn pc_prio_a() {
    // `PRIO_USER` reads the lowest priority among ALL the user's processes, so it depends on the machine (an app updater
    // running at -1 turned this tooth red on 27/12): that one line is compared with PHP's own reading, taken right before
    // and right after phpr runs. Without the oracle binary the expected value is the plain 0.
    let script = r##"var_dump(pcntl_getpriority(), pcntl_getpriority(null), pcntl_getpriority(posix_getpid(), PRIO_PROCESS), pcntl_getpriority(0, PRIO_PGRP), pcntl_getpriority(posix_getuid(), PRIO_USER));"##;
    let oracle = || {
        let o = Command::new("/opt/homebrew/opt/php/bin/php").arg("-r").arg("var_dump(pcntl_getpriority(posix_getuid(), PRIO_USER));").output().ok()?;
        o.status.success().then(|| String::from_utf8_lossy(&o.stdout).trim().to_string())
    };
    let before = oracle().unwrap_or_else(|| "int(0)".to_string());
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    let after = oracle().unwrap_or_else(|| "int(0)".to_string());
    let got = String::from_utf8_lossy(&out.stdout).trim().to_string();
    let want = |last: &str| format!("int(0)\nint(0)\nint(0)\nint(0)\n{last}");
    assert!(got == want(&before) || got == want(&after), "got: {got}; PHP read {before} before and {after} after");
    assert_eq!(out.status.code(), Some(0));
}

#[test]
fn pc_prio_b() {
    check(r##"foreach ([[999999], [0, 77], [5, PRIO_DARWIN_THREAD], [-5, PRIO_USER]] as $a) { try { var_dump(pcntl_getpriority(...$a)); var_dump(pcntl_get_last_error()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Warning: pcntl_getpriority(): Error 3: No process was located using the given parameters in Command line code on line 1
bool(false)
int(3)
ValueError: pcntl_getpriority(): Argument #2 ($mode) must be one of PRIO_PGRP, PRIO_USER, PRIO_PROCESS or PRIO_DARWIN_THREAD
ValueError: pcntl_getpriority(): Argument #1 ($process_id) must be 0 (zero) if PRIO_DARWIN_THREAD is provided as second parameter
ValueError: pcntl_getpriority(): Argument #1 ($process_id) is not a valid process, process group, or user ID"##, 0);
}

#[test]
fn pc_prio_c() {
    check(r##"foreach ([[0], [0, null], [0, 999999], [0, 0, 77], [0, 5, PRIO_DARWIN_THREAD], [7, 0, PRIO_DARWIN_THREAD], [-10]] as $a) { try { var_dump(pcntl_setpriority(...$a)); var_dump(pcntl_get_last_error()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"bool(true)
int(0)
bool(true)
int(0)

Warning: pcntl_setpriority(): Error 3: No process was located using the given parameters in Command line code on line 1
bool(false)
int(3)
ValueError: pcntl_setpriority(): Argument #3 ($mode) must be one of PRIO_PGRP, PRIO_USER, PRIO_PROCESS or PRIO_DARWIN_THREAD
ValueError: pcntl_setpriority(): Argument #2 ($process_id) must be 0 (zero) if PRIO_DARWIN_THREAD is provided as second parameter
bool(true)
int(22)

Warning: pcntl_setpriority(): Error 13: Only a super user may attempt to increase the process priority in Command line code on line 1
bool(false)
int(13)"##, 0);
}

#[test]
fn pc_strerr() {
    check(r##"foreach ([0, 1, 10, 4, 9999] as $e) echo pcntl_strerror($e), "\n"; var_dump(pcntl_get_last_error(), pcntl_errno());"##, r##"Undefined error: 0
Operation not permitted
No child processes
Interrupted system call
Unknown error: 9999
int(0)
int(0)"##, 0);
}

#[test]
fn pc_argc() {
    check(r##"foreach (["pcntl_fork" => [1], "pcntl_alarm" => [], "pcntl_wifexited" => ["x"], "pcntl_exec" => [], "pcntl_exec " => ["/bin/echo", "x"], "pcntl_strerror" => [], "pcntl_wait" => [], "pcntl_waitpid" => [1], "pcntl_wexitstatus" => [[]], "pcntl_getpriority" => ["a"]] as $f => $a) { $f = trim($f); try { $f(...$a); echo "$f ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ArgumentCountError: pcntl_fork() expects exactly 0 arguments, 1 given
ArgumentCountError: pcntl_alarm() expects exactly 1 argument, 0 given
TypeError: pcntl_wifexited(): Argument #1 ($status) must be of type int, string given
ArgumentCountError: pcntl_exec() expects at least 1 argument, 0 given
TypeError: pcntl_exec(): Argument #2 ($args) must be of type array, string given
ArgumentCountError: pcntl_strerror() expects exactly 1 argument, 0 given
ArgumentCountError: pcntl_wait() expects at least 1 argument, 0 given
ArgumentCountError: pcntl_waitpid() expects at least 2 arguments, 1 given
TypeError: pcntl_wexitstatus(): Argument #1 ($status) must be of type int, array given
TypeError: pcntl_getpriority(): Argument #1 ($process_id) must be of type ?int, string given"##, 0);
}

#[test]
fn pc_dyn() {
    check(r##"$f = "pcntl_waitpid"; $p = pcntl_fork(); if (!$p) exit(2); $w = "pcntl_wexitstatus"; pcntl_waitpid($p, $st); var_dump($w($st));"##, r##"int(2)"##, 0);
}

#[test]
fn pc_stopped() {
    check(r##"$p = pcntl_fork(); if ($p === 0) { posix_kill(posix_getpid(), SIGSTOP); exit(0); } pcntl_waitpid($p, $st, WUNTRACED); var_dump(pcntl_wifstopped($st), pcntl_wstopsig($st) === SIGSTOP); posix_kill($p, SIGCONT); pcntl_waitpid($p, $st); var_dump(pcntl_wifexited($st));"##, r##"bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn pc_sleep_a() {
    check(r##"var_dump(sleep(0), usleep(10), time_nanosleep(0, 1000)); foreach (["sleep" => [-1], "usleep" => [-1], "time_nanosleep" => [-1, 0], "time_nanosleep " => [0, -1], "time_nanosleep  " => [0, 2000000000], "sleep " => [], "usleep " => ["x"], "sleep  " => [1, 2]] as $f => $a) { $f = trim($f); try { var_dump($f(...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"int(0)
NULL
bool(true)
ValueError: sleep(): Argument #1 ($seconds) must be greater than or equal to 0
ValueError: usleep(): Argument #1 ($microseconds) must be greater than or equal to 0
ValueError: time_nanosleep(): Argument #1 ($seconds) must be greater than or equal to 0
ValueError: time_nanosleep(): Argument #2 ($nanoseconds) must be greater than or equal to 0
ValueError: Nanoseconds was not in the range 0 to 999 999 999 or seconds was negative
ArgumentCountError: sleep() expects exactly 1 argument, 0 given
TypeError: usleep(): Argument #1 ($microseconds) must be of type int, string given
ArgumentCountError: sleep() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn pc_sleep_b() {
    check(r##"pcntl_async_signals(true); pcntl_signal(SIGALRM, function ($s) { echo "alarm $s\n"; }); pcntl_alarm(1); $t = microtime(true); $r = sleep(4); echo "rem ", $r, " ", microtime(true) - $t < 2.5 ? "short" : "long", "\n";"##, r##"alarm 14
rem 3 short"##, 0);
}

#[test]
fn pc_sleep_c() {
    check(r##"pcntl_signal(SIGALRM, function ($s) { echo "alarm $s\n"; }); pcntl_alarm(1); $r = sleep(3); echo "rem $r\n"; pcntl_signal_dispatch(); echo "end\n";"##, r##"rem 2
alarm 14
end"##, 0);
}

#[test]
fn pc_sleep_d() {
    check(r##"$f = "sleep"; var_dump($f(0)); var_dump(array_map("usleep", [1, 2])); var_dump(function_exists("time_nanosleep"), is_callable("sleep")); $r = new ReflectionFunction("sleep"); var_dump($r->isInternal());"##, r##"int(0)
array(2) {
  [0]=>
  NULL
  [1]=>
  NULL
}
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn pc_daemon() {
    check(r##"pcntl_async_signals(true); $n = 0; pcntl_signal(SIGCHLD, function ($s, $i) use (&$n) { $n++; echo "chld ", $i["status"], "\n"; }); $p = pcntl_fork(); if ($p === 0) { exit(4); } while (!$n) { sleep(1); } pcntl_waitpid($p, $s); var_dump(pcntl_wexitstatus($s));"##, r##"chld 4
int(4)"##, 0);
}

#[test]
fn pc_wait_t() {
    check(r##"foreach ([["pcntl_waitpid", ["x", 0]], ["pcntl_wait", [0, "y"]], ["pcntl_waitid", [[], 1]]] as [$f, $a]) { try { $s = $a[1]; if ($f === "pcntl_waitpid") pcntl_waitpid($a[0], $s); elseif ($f === "pcntl_wait") pcntl_wait($s, $a[1]); else pcntl_waitid($a[0], $a[1]); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } var_dump(pcntl_waitid(P_PID, null, $i), $i ?? "unset", pcntl_waitid(99, 1));"##, r##"TypeError: pcntl_waitpid(): Argument #1 ($process_id) must be of type int, string given
TypeError: pcntl_wait(): Argument #2 ($flags) must be of type int, string given
TypeError: pcntl_waitid(): Argument #1 ($idtype) must be of type int, array given
bool(false)
string(5) "unset"
bool(false)"##, 0);
}

#[test]
fn pc_nano_a() {
    check(r##"var_dump(time_nanosleep(0, 1000)); var_dump(time_nanosleep(0, 0));"##, r##"bool(true)
bool(true)"##, 0);
}

#[test]
fn pc_nano_b() {
    check(r##"foreach ([[-1, 0], [0, -1], [0, 1000000000], [0, 2000000000]] as [$s, $n]) { try { var_dump(time_nanosleep($s, $n)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"ValueError: time_nanosleep(): Argument #1 ($seconds) must be greater than or equal to 0
ValueError: time_nanosleep(): Argument #2 ($nanoseconds) must be greater than or equal to 0
ValueError: Nanoseconds was not in the range 0 to 999 999 999 or seconds was negative
ValueError: Nanoseconds was not in the range 0 to 999 999 999 or seconds was negative"##, 0);
}

#[test]
fn pc_nano_c() {
    check(r##"try { var_dump(time_nanosleep("x", 1)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump(time_nanosleep(1)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(function_exists("time_nanosleep"));"##, r##"TypeError: time_nanosleep(): Argument #1 ($seconds) must be of type int, string given
ArgumentCountError: time_nanosleep() expects exactly 2 arguments, 1 given
bool(true)"##, 0);
}

#[test]
fn pc_nano_d() {
    check(r##"pcntl_signal(SIGALRM, function () { echo "alarm\n"; }); pcntl_alarm(1); $r = time_nanosleep(3, 0); var_dump(is_array($r), array_keys($r), $r["seconds"] >= 1); pcntl_signal_dispatch();"##, r##"bool(true)
array(2) {
  [0]=>
  string(7) "seconds"
  [1]=>
  string(11) "nanoseconds"
}
bool(true)
alarm"##, 0);
}
