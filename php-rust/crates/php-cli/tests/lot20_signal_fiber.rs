//! S-195, lot 20: signal handlers ($siginfo, fiber switch block), Fiber constructor and Fiber::suspend() frames
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn sf_sig_a() {
    check(r##"pcntl_signal(SIGUSR1, function ($n, $i) { unset($i["pid"]); var_dump($n === SIGUSR1, $i["signo"] === SIGUSR1, $i["errno"], $i["code"], array_keys($i), $i["uid"] === posix_getuid()); }); posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch();"##, r##"bool(true)
bool(true)
int(0)
int(0)
array(4) {
  [0]=>
  string(5) "signo"
  [1]=>
  string(5) "errno"
  [2]=>
  string(4) "code"
  [3]=>
  string(3) "uid"
}
bool(true)"##, 0);
}

#[test]
fn sf_sig_b() {
    check(r##"pcntl_signal(SIGHUP, function ($n, $i) { var_dump(array_keys($i)); }); pcntl_signal(SIGUSR2, function ($n, $i) { var_dump(array_keys($i), $i["pid"] === posix_getpid()); }); posix_kill(posix_getpid(), SIGHUP); posix_kill(posix_getpid(), SIGUSR2); pcntl_signal_dispatch();"##, r##"array(3) {
  [0]=>
  string(5) "signo"
  [1]=>
  string(5) "errno"
  [2]=>
  string(4) "code"
}
array(5) {
  [0]=>
  string(5) "signo"
  [1]=>
  string(5) "errno"
  [2]=>
  string(4) "code"
  [3]=>
  string(3) "pid"
  [4]=>
  string(3) "uid"
}
bool(true)"##, 0);
}

#[test]
fn sf_sig_c() {
    check(r##"pcntl_signal(SIGUSR1, function () { try { (new Fiber(function () { echo "in\n"; }))->start(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }); posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch(); (new Fiber(function () { echo "after\n"; }))->start();"##, r##"FiberError: Cannot switch fibers in current execution context
after"##, 0);
}

#[test]
fn sf_sig_d() {
    check(r##"$f = new Fiber(function () { Fiber::suspend(1); echo "resumed\n"; }); $f->start(); pcntl_signal(SIGUSR1, function () use ($f) { try { $f->resume(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $f->throw(new Exception("x")); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }); posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch(); $f->resume();"##, r##"FiberError: Cannot switch fibers in current execution context
FiberError: Cannot switch fibers in current execution context
resumed"##, 0);
}

#[test]
fn sf_sig_e() {
    check(r##"pcntl_signal(SIGUSR1, function () { if (Fiber::getCurrent() !== null) { try { Fiber::suspend(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; foreach ($e->getTrace() as $t) echo ($t["class"] ?? ""), ($t["type"] ?? ""), preg_replace("/:.*/", "", $t["function"]), "\n"; } } }); $f = new Fiber(function () { echo "start\n"; posix_kill(posix_getpid(), SIGUSR1); pcntl_signal_dispatch(); echo "end\n"; }); $f->start();"##, r##"start
Cannot switch fibers in current execution context
Fiber::suspend
{closure
pcntl_signal_dispatch
{closure
Fiber->start
end"##, 0);
}

#[test]
fn sf_sig_f() {
    check(r##"pcntl_async_signals(true); pcntl_signal(SIGUSR1, function () { try { Fiber::suspend(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; foreach ($e->getTrace() as $t) echo ($t["class"] ?? ""), ($t["type"] ?? ""), preg_replace("/:.*/", "", $t["function"]), isset($t["file"]) ? " f" : " i", "\n"; } }); $f = new Fiber(function () { echo "start\n"; posix_kill(posix_getpid(), SIGUSR1); echo "end\n"; }); $f->start(); echo "done\n";"##, r##"start
Cannot switch fibers in current execution context
Fiber::suspend f
{closure i
posix_kill f
{closure i
Fiber->start f
end
done"##, 0);
}

#[test]
fn sf_sig_g() {
    check(r##"pcntl_signal(SIGUSR1, function () { throw new Exception("from handler"); }); posix_kill(posix_getpid(), SIGUSR1); try { pcntl_signal_dispatch(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } $f = new Fiber(function () { echo Fiber::suspend(5), "\n"; }); echo $f->start(), "\n"; $f->resume("r");"##, r##"from handler
5
r"##, 0);
}

#[test]
fn sf_sig_h() {
    check(r##"pcntl_async_signals(true); $n = 0; pcntl_signal(SIGUSR1, function () use (&$n) { $n++; }); for ($i = 0; $i < 3; $i++) posix_kill(posix_getpid(), SIGUSR1); var_dump($n); var_dump(posix_kill(posix_getpid(), 0));"##, r##"int(3)
bool(true)"##, 0);
}

#[test]
fn sf_sus_a() {
    check(r##"try { Fiber::suspend(1); } catch (FiberError $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["type"], $e->getTrace()[0]["class"], $e->getTrace()[0]["args"]); }"##, r##"Cannot suspend outside of a fiber
#0 Command line code(1): Fiber::suspend(1)
#1 {main}
string(2) "::"
string(5) "Fiber"
array(1) {
  [0]=>
  int(1)
}"##, 0);
}

#[test]
fn sf_sus_b() {
    check(r##"function f() { Fiber::suspend(); } try { f(); } catch (FiberError $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): Fiber::suspend()
#1 Command line code(1): f()
#2 {main}"##, 0);
}

#[test]
fn sf_ctor_a() {
    check(r##"$f = new Fiber(function () { return 1; }); try { $f->__construct(function () {}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }"##, r##"FiberError: Cannot call constructor twice
#0 Command line code(1): Fiber->__construct(Object(Closure))
#1 {main}"##, 0);
}

#[test]
fn sf_ctor_b() {
    check(r##"$f = new Fiber(function () { return 1; }); foreach ([1, "nope", "strlen"] as $v) { try { $f->__construct($v); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, no array or string given
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, function "nope" not found or invalid function name
FiberError: Cannot call constructor twice"##, 0);
}

#[test]
fn sf_ctor_c() {
    check(r##"$f = new Fiber(function () { return 1; }); try { $f->__construct(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: Fiber::__construct() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn sf_ctor_d() {
    check(r##"foreach ([1, "nope", [1,2], "A::b", null, 1.5, new stdClass] as $v) { try { new Fiber($v); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; } } echo "ok\n";"##, r##"TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, no array or string given
#0 Command line code(1): Fiber->__construct(1)
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, function "nope" not found or invalid function name
#0 Command line code(1): Fiber->__construct('nope')
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, first array member is not a valid class name or object
#0 Command line code(1): Fiber->__construct(Array)
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, class "A" not found
#0 Command line code(1): Fiber->__construct('A::b')
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, no array or string given
#0 Command line code(1): Fiber->__construct(NULL)
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, no array or string given
#0 Command line code(1): Fiber->__construct(1.5)
#1 {main}
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, no array or string given
#0 Command line code(1): Fiber->__construct(Object(stdClass))
#1 {main}
ok"##, 0);
}

#[test]
fn sf_ctor_e() {
    check(r##"class K { function m() { echo "m\n"; } static function s() { echo "s\n"; } function __invoke() { echo "inv\n"; } } (new Fiber([new K, "m"]))->start(); (new Fiber("K::s"))->start(); (new Fiber(new K))->start(); (new Fiber(["K", "s"]))->start(); $f = new Fiber(fn() => 3); $f->start(); var_dump($f->getReturn());"##, r##"m
s
inv
s
int(3)"##, 0);
}

#[test]
fn sf_ctor_f() {
    check(r##"$r = new ReflectionMethod("Fiber", "__construct"); var_dump($r->getNumberOfParameters()); $f = (new ReflectionClass("Fiber"))->newInstance(function () { echo "x\n"; }); $f->start(); try { (new ReflectionClass("Fiber"))->newInstance("zzz"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"int(1)
x
TypeError: Fiber::__construct(): Argument #1 ($callback) must be a valid callback, function "zzz" not found or invalid function name"##, 0);
}
