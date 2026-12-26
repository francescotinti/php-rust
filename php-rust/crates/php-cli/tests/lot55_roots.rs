//! S-195, lot 55: floats in the conversion diagnostics, the `precision` directive, `unserialize()` with bytes after the value.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn float_repr_in_conversion_diagnostics() {
    check(r##"$s = "abcdef"; var_dump(isset($s[3.141592653589793]), $s[1.5] ?? 'x'); $a = [1,2,3,4]; var_dump($a[M_PI], isset($a[1.25]));
$a[2.718281828459045] = 9; $m = 2.000000000000001; $n = 1.9999999999999998; $q = 0.1234567890123456789; var_dump(7 % $m, 1 << 1.1, ~$n, 1 | $q);
function ti(int $i) { return $i; } try { ti(1.123456789012345678); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump(chr(65.123456789012345), str_repeat("a", $m));
$b = []; $b[1e20] = 1; $b[-1.5e-10] = 2; var_dump($b); $big = 1.2345678901234567e30; var_dump((int) 1e25, $big % 3, 1.5 % 2, 3.7 | 0);"##, r##"Deprecated: Implicit conversion from float 3.141592653589793 to int loses precision in Command line code on line 1
bool(true)
string(1) "b"

Deprecated: Implicit conversion from float 3.141592653589793 to int loses precision in Command line code on line 1

Deprecated: Implicit conversion from float 1.25 to int loses precision in Command line code on line 1
int(4)
bool(true)

Deprecated: Implicit conversion from float 2.718281828459045 to int loses precision in Command line code on line 2

Deprecated: Implicit conversion from float 2.000000000000001 to int loses precision in Command line code on line 2

Deprecated: Implicit conversion from float 1.1 to int loses precision in Command line code on line 2

Deprecated: Implicit conversion from float 1.9999999999999998 to int loses precision in Command line code on line 2

Deprecated: Implicit conversion from float 0.12345678901234568 to int loses precision in Command line code on line 2
int(1)
int(2)
int(-2)
int(1)

Deprecated: Implicit conversion from float 1.1234567890123457 to int loses precision in Command line code on line 3

Deprecated: Implicit conversion from float 65.12345678901235 to int loses precision in Command line code on line 3

Deprecated: Implicit conversion from float 2.000000000000001 to int loses precision in Command line code on line 3
string(1) "A"
string(2) "aa"

Warning: The float 1.0E+20 is not representable as an int, cast occurred in Command line code on line 4

Deprecated: Implicit conversion from float -1.5E-10 to int loses precision in Command line code on line 4
array(2) {
  [7766279631452241920]=>
  int(1)
  [0]=>
  int(2)
}

Warning: The float 1.0E+25 is not representable as an int, cast occurred in Command line code on line 4

Warning: The float 1.2345678901234567E+30 is not representable as an int, cast occurred in Command line code on line 4

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 4

Deprecated: Implicit conversion from float 3.7 to int loses precision in Command line code on line 4
int(1590897979265384448)
int(0)
int(1)
int(3)"##, 0);
}

#[test]
fn precision_directive_is_followed() {
    check(r##"$f = 1/3; $g = 1e15; $h = 0.1 + 0.2; $k = -2.5e-5;
function show($t) { global $f, $g, $h, $k; echo $t, ': ', $f, ' ', $g, ' ', $h, ' ', $k, ' | ', "$f", ' ', strval($h), ' ', (string) $g, ' ', implode(',', [$f, $k]), ' ', $f . 'x', ' ', print_r($h, true), ' '; var_dump($f, $h); echo json_encode([$f, $h]), ' ', var_export($h, true), ' ', serialize($h), ' ', number_format($f, 4), ' ', sprintf('%s %.3f %g %e', $f, $f, $f, $f), ' ', round($f, 3), ' ', intval($g), "\n"; }
show('default'); foreach ([17, 5, 1, 0, -1, 20, 14, 100] as $p) { var_dump(ini_set('precision', $p)); show("p$p"); }
var_dump(ini_set('precision', -2), ini_get('precision')); show('after -2'); var_dump(ini_set('precision', 'abc')); show('abc'); ini_restore('precision'); show('restored'); var_dump(ini_get('precision'));
ini_set('precision', 3); $v = 1.23456; var_dump($v == '1.23', '1.23456' == $v, $v . '' === '1.23', array_sum([0.1, 0.2]), $v + 0, 7.0, -0.0); $z = 7.0; $w = 1e100; $t = 123456.0; $u = 0.00012345; $r = 999.5; echo $z, ' ', $w, ' ', $t, ' ', $u, ' ', $r, "\n";"##, r##"default: 0.33333333333333 1.0E+15 0.3 -2.5E-5 | 0.33333333333333 0.3 1.0E+15 0.33333333333333,-2.5E-5 0.33333333333333x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333333333333 0.333 0.333333 3.333333e-1 0.333 1000000000000000
string(2) "14"
p17: 0.33333333333333331 1000000000000000 0.30000000000000004 -2.5000000000000001E-5 | 0.33333333333333331 0.30000000000000004 1000000000000000 0.33333333333333331,-2.5000000000000001E-5 0.33333333333333331x 0.30000000000000004 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333333333333331 0.333 0.333333 3.333333e-1 0.33300000000000002 1000000000000000
string(2) "17"
p5: 0.33333 1.0E+15 0.3 -2.5E-5 | 0.33333 0.3 1.0E+15 0.33333,-2.5E-5 0.33333x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333 0.333 0.333333 3.333333e-1 0.333 1000000000000000
string(1) "5"
p1: 0.3 1.0E+15 0.3 -3.0E-5 | 0.3 0.3 1.0E+15 0.3,-3.0E-5 0.3x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.3 0.333 0.333333 3.333333e-1 0.3 1000000000000000
string(1) "1"
p0: 0.3 1.0E+15 0.3 -3.0E-5 | 0.3 0.3 1.0E+15 0.3,-3.0E-5 0.3x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.3 0.333 0.333333 3.333333e-1 0.3 1000000000000000
string(1) "0"
p-1: 0.3333333333333333 1000000000000000 0.30000000000000004 -2.5E-5 | 0.3333333333333333 0.30000000000000004 1000000000000000 0.3333333333333333,-2.5E-5 0.3333333333333333x 0.30000000000000004 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.3333333333333333 0.333 0.333333 3.333333e-1 0.333 1000000000000000
string(2) "-1"
p20: 0.33333333333333331483 1000000000000000 0.30000000000000004441 -2.5000000000000001198E-5 | 0.33333333333333331483 0.30000000000000004441 1000000000000000 0.33333333333333331483,-2.5000000000000001198E-5 0.33333333333333331483x 0.30000000000000004441 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333333333333331483 0.333 0.333333 3.333333e-1 0.33300000000000001821 1000000000000000
string(2) "20"
p14: 0.33333333333333 1.0E+15 0.3 -2.5E-5 | 0.33333333333333 0.3 1.0E+15 0.33333333333333,-2.5E-5 0.33333333333333x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333333333333 0.333 0.333333 3.333333e-1 0.333 1000000000000000
string(2) "14"
p100: 0.333333333333333314829616256247390992939472198486328125 1000000000000000 0.3000000000000000444089209850062616169452667236328125 -2.500000000000000119804340059648239957823534496128559112548828125E-5 | 0.333333333333333314829616256247390992939472198486328125 0.3000000000000000444089209850062616169452667236328125 1000000000000000 0.333333333333333314829616256247390992939472198486328125,-2.500000000000000119804340059648239957823534496128559112548828125E-5 0.333333333333333314829616256247390992939472198486328125x 0.3000000000000000444089209850062616169452667236328125 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.333333333333333314829616256247390992939472198486328125 0.333 0.333333 3.333333e-1 0.333000000000000018207657603852567262947559356689453125 1000000000000000
bool(false)
string(3) "100"
after -2: 0.333333333333333314829616256247390992939472198486328125 1000000000000000 0.3000000000000000444089209850062616169452667236328125 -2.500000000000000119804340059648239957823534496128559112548828125E-5 | 0.333333333333333314829616256247390992939472198486328125 0.3000000000000000444089209850062616169452667236328125 1000000000000000 0.333333333333333314829616256247390992939472198486328125,-2.500000000000000119804340059648239957823534496128559112548828125E-5 0.333333333333333314829616256247390992939472198486328125x 0.3000000000000000444089209850062616169452667236328125 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.333333333333333314829616256247390992939472198486328125 0.333 0.333333 3.333333e-1 0.333000000000000018207657603852567262947559356689453125 1000000000000000
string(3) "100"
abc: 0.3 1.0E+15 0.3 -3.0E-5 | 0.3 0.3 1.0E+15 0.3,-3.0E-5 0.3x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.3 0.333 0.333333 3.333333e-1 0.3 1000000000000000
restored: 0.33333333333333 1.0E+15 0.3 -2.5E-5 | 0.33333333333333 0.3 1.0E+15 0.33333333333333,-2.5E-5 0.33333333333333x 0.3 float(0.3333333333333333)
float(0.30000000000000004)
[0.3333333333333333,0.30000000000000004] 0.30000000000000004 d:0.30000000000000004; 0.3333 0.33333333333333 0.333 0.333333 3.333333e-1 0.333 1000000000000000
string(2) "14"
bool(false)
bool(true)
bool(true)
float(0.30000000000000004)
float(1.23456)
float(7)
float(-0)
7 1.0E+100 1.23E+5 0.000123 1.0E+3"##, 0);
}

#[test]
fn unserialize_extra_data() {
    check(r##"class W { public $a = 1; }
foreach (['i:1;xx', 'a:1:{i:0;i:1;}trail', '', 'N;N;', 'b:1;b:0;', 's:3:"abc";;', 'd:0.5; ', 'O:8:"stdClass":1:{s:1:"a";i:1;}x', 'O:1:"W":1:{s:1:"a";i:2;}zz', 'a:2:{i:0;i:1;i:1;i:2;}' . "\n", 'i:1;' . "\0", 'i:5;', 'a:0:{}', 's:0:"";', 'i:1; i:2;'] as $s) { echo json_encode($s), ' => '; var_dump(unserialize($s)); }
var_dump(@unserialize('i:1;xx'), error_get_last()['message'] ?? null); var_dump(unserialize('i:1;xx', ['allowed_classes' => false]), unserialize(false), unserialize(null));
set_error_handler(function($n, $m) { echo "H: $m\n"; return true; }); var_dump(unserialize('b:1;tail'), unserialize('garbage') === false);"##, r##""i:1;xx" => 
Warning: unserialize(): Extra data starting at offset 4 of 6 bytes in Command line code on line 2
int(1)
"a:1:{i:0;i:1;}trail" => 
Warning: unserialize(): Extra data starting at offset 14 of 19 bytes in Command line code on line 2
array(1) {
  [0]=>
  int(1)
}
"" => bool(false)
"N;N;" => 
Warning: unserialize(): Extra data starting at offset 2 of 4 bytes in Command line code on line 2
NULL
"b:1;b:0;" => 
Warning: unserialize(): Extra data starting at offset 4 of 8 bytes in Command line code on line 2
bool(true)
"s:3:\"abc\";;" => 
Warning: unserialize(): Extra data starting at offset 10 of 11 bytes in Command line code on line 2
string(3) "abc"
"d:0.5; " => 
Warning: unserialize(): Extra data starting at offset 6 of 7 bytes in Command line code on line 2
float(0.5)
"O:8:\"stdClass\":1:{s:1:\"a\";i:1;}x" => 
Warning: unserialize(): Extra data starting at offset 31 of 32 bytes in Command line code on line 2
object(stdClass)#1 (1) {
  ["a"]=>
  int(1)
}
"O:1:\"W\":1:{s:1:\"a\";i:2;}zz" => 
Warning: unserialize(): Extra data starting at offset 24 of 26 bytes in Command line code on line 2
object(W)#1 (1) {
  ["a"]=>
  int(2)
}
"a:2:{i:0;i:1;i:1;i:2;}\n" => 
Warning: unserialize(): Extra data starting at offset 22 of 23 bytes in Command line code on line 2
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
"i:1;\u0000" => 
Warning: unserialize(): Extra data starting at offset 4 of 5 bytes in Command line code on line 2
int(1)
"i:5;" => int(5)
"a:0:{}" => array(0) {
}
"s:0:\"\";" => string(0) ""
"i:1; i:2;" => 
Warning: unserialize(): Extra data starting at offset 4 of 9 bytes in Command line code on line 2
int(1)
int(1)
string(57) "unserialize(): Extra data starting at offset 4 of 6 bytes"

Warning: unserialize(): Extra data starting at offset 4 of 6 bytes in Command line code on line 3

Deprecated: unserialize(): Passing null to parameter #1 ($data) of type string is deprecated in Command line code on line 3
int(1)
bool(false)
bool(false)
H: unserialize(): Extra data starting at offset 4 of 8 bytes
H: unserialize(): Error at offset 0 of 7 bytes
bool(true)
bool(true)"##, 0);
}
