//! S-195, lot 67: missing warnings and errors one step from the pass (by-ref foreach, resource keys, return through finally, magic RMW, by-ref dynamic call).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn foreach_by_ref_over_a_variable_that_became_a_scalar_warns() {
    check(r##"set_error_handler(function($n, $s) { echo "[$n] $s\n"; return true; }); function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $a = [1, 2, 3]; foreach ($a as $k => &$v) { if ($k == 1) { $a = null; } } echo "a\n"; $a = [1, 2]; foreach ($a as &$v) { $a = false; } echo "b\n"; $a = [1, 2]; foreach ($a as &$v) { $a = 1.5; } echo "c\n"; $a = [1, 2]; foreach ($a as &$v) { $a = new stdClass; } echo "d\n"; $a = [1]; foreach ($a as &$v) { $a = "s"; } echo "e\n"; $a = [1, 2]; foreach ($a as &$v) { $a = []; } echo "f\n";"##, r##"[2] foreach() argument must be of type array|object, null given
a
[2] foreach() argument must be of type array|object, false given
b
[2] foreach() argument must be of type array|object, float given
c
d
[2] foreach() argument must be of type array|object, string given
e
f"##, 0);
}

#[test]
fn unset_with_a_resource_key_removes_the_element() {
    check(r##"set_error_handler(function($n, $s) { echo "[$n] $s\n"; return true; }); function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $r = fopen('php://memory', 'r'); $i = (int)$r; $a = [$i => 'x', -1 => 'y']; unset($a[$r]); var_dump(count($a)); $b = ['k' => [$i => 1, -2 => 2]]; unset($b['k'][$r]); var_dump(count($b['k'])); unset($b['zz'][$r]); $n = null; unset($n[$r]); $s = 'str'; try { unset($s[$r]); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } echo "end\n";"##, r##"[2] Resource ID#5 used as offset, casting to integer (5)
int(1)
[2] Resource ID#5 used as offset, casting to integer (5)
int(1)
Error: Cannot unset string offsets
end"##, 0);
}

#[test]
fn return_type_is_judged_before_the_finally_runs() {
    check(r##"set_error_handler(function($n, $s) { echo "[$n] $s\n"; return true; }); function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } function r1(): int { $d = 1.5; try { return $d; } finally { echo "fin1\n"; } } function r2(): int { try { return "x"; } finally { echo "fin2\n"; } } function r3(): string { $d = 5; try { return $d; } finally { $d = 7; echo "fin3\n"; } } function r5(): int { try { try { return "12abc"; } finally { echo "fin5a\n"; } } finally { echo "fin5b\n"; } } function r6(): int { try { return 1.5; } finally { return 9; } } function r7(): void { try { return; } finally { echo "fin7\n"; } } class RC { function ok(): self { try { return $this; } finally { echo "fin10\n"; } } } t('r1'); t('r2'); t('r3'); t('r5'); t('r6'); t('r7'); t(fn() => (new RC)->ok()); $cl = function(): int { try { return "7"; } finally { echo "finc\n"; } }; t($cl);"##, r##"[8192] Implicit conversion from float 1.5 to int loses precision
fin1
1
fin2
TypeError: r2(): Return value must be of type int, string returned
fin3
'5'
fin5a
fin5b
TypeError: r5(): Return value must be of type int, string returned
[8192] Implicit conversion from float 1.5 to int loses precision
9
fin7
NULL
fin10
RC
finc
7"##, 0);
}

#[test]
fn compound_assignment_reads_a_magic_property_through_get() {
    check(r##"class T { public $o; public $real = 3; function __get($k) { echo "get $k\n"; return 6; } function __set($k, $v) { echo "set $k ", var_export($v, true), "\n"; } } $x = new T; $x->o = new T; $n = 'p'; $x->$n /= 2; $x->$n++; ++$x->$n; $x->$n--; $x->$n .= 'a'; $x->o->$n += 1; $x->o->b += 1; $x->o->b++; $x->{'q'} *= 2; $m = 'real'; $x->$m += 1; $x->o->real .= 'z'; var_dump($x->real, $x->o->real); $arr = ['o' => new T]; $arr['o']->$n += 1; $arr['o']->zz++;"##, r##"get p
set p 3
get p
set p 7
get p
set p 7
get p
set p 5
get p
set p '6a'
get p
set p 7
get b
set b 7
get b
set b 7
get q
set q 12
int(4)
string(2) "3z"
get p
set p 7
get zz
set zz 7"##, 0);
}

#[test]
fn dynamic_call_refuses_a_value_on_a_by_reference_parameter() {
    check(r##"set_error_handler(function($n, $s) { echo "[$n] $s\n"; return true; }); function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } function rf(&$x) { $x = 1; return 2; } $fn = 'rf'; $j = 5; t(fn() => $fn(1)); t(fn() => $fn("s")); t(fn() => $fn($j + 1)); t(fn() => $fn([1])); t(fn() => $fn(null)); t(fn() => $fn($j)); function two($a, &$b) { $b = 1; return 3; } $t2 = 'two'; t(fn() => $t2(1, $j)); t(fn() => $t2($j, 2)); $c = function &(&$x) { return $x; }; t(fn() => $c(2)); $v1 = fn($x) => $x; t(fn() => $v1(2)); $st = 'strlen'; t(fn() => $st('abc')); t(fn() => ('r' . 'f')(5));"##, r##"Error: rf(): Argument #1 ($x) could not be passed by reference
Error: rf(): Argument #1 ($x) could not be passed by reference
Error: rf(): Argument #1 ($x) could not be passed by reference
Error: rf(): Argument #1 ($x) could not be passed by reference
Error: rf(): Argument #1 ($x) could not be passed by reference
2
3
Error: two(): Argument #2 ($b) could not be passed by reference
Error: {closure:Command line code:1}(): Argument #1 ($x) could not be passed by reference
2
3
Error: rf(): Argument #1 ($x) could not be passed by reference"##, 0);
}
