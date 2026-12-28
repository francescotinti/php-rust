//! S-195, lot 69: a namespaced function that shadows a host builtin, found at the first run of the call site; `$$n` named "this".
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_namespaced_function_shadows_a_host_builtin_declared_at_run_time() {
    check(r##"namespace Foo; function decl() { function class_exists() { return 'mine ' . __FUNCTION__; } function sprintf() { return 'S!'; } function json_encode($v) { return 'J!'; } function array_map($c, $a) { return 'M!'; } function is_callable($c) { return 'C!'; } } var_dump(function_exists('Foo\\sprintf')); decl(); var_dump(CLASS_EXISTS('Foo'), sprintf('%s', 1), json_encode([1]), array_map('strlen', ['a']), is_callable('x'), \sprintf('%s', 2), \json_encode([1]), implode(',', [1, 2]), function_exists('Foo\\sprintf'));"##, r##"bool(false)
string(21) "mine Foo\class_exists"
string(2) "S!"
string(2) "J!"
string(2) "M!"
string(2) "C!"
string(1) "2"
string(3) "[1]"
string(3) "1,2"
bool(true)"##, 0);
}

#[test]
fn a_call_site_keeps_what_it_found_at_its_first_run() {
    check(r##"namespace Foo; for ($i = 0; $i < 3; $i++) { echo sprintf('%d:', $i), implode('', ['ab']), "\n"; if ($i == 0) { eval('namespace Foo; function sprintf($f, ...$a) { return "S!"; } function implode(...$a) { return "I!"; }'); } } echo sprintf('%d', 7), implode('', ['z']), "\n"; function f() { return ucwords_like(); } function ucwords_like() { return json_encode([1]); } echo f(), "\n"; eval('namespace Foo; function json_encode($v) { return "late"; }'); echo f(), json_encode([2]), "\n";"##, r##"0:ab
1:ab
2:ab
S!I!
[1]
[1]late"##, 0);
}

#[test]
fn a_variable_variable_named_this_reads_the_object() {
    check(r##"class T { public $p = 5; function m() { $n = "this"; var_dump($$n === $this, $$n->p); $f = fn() => $$n; var_dump($f() === $this); $g = function() use ($n) { return $$n; }; var_dump($g() === $this); $v = "n"; var_dump($$v); } } (new T)->m();"##, r##"bool(true)
int(5)
bool(true)
bool(true)
string(4) "this""##, 0);
}
