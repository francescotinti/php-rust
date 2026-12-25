//! S-195, lot 46: NAN warns on every conversion to string; sprintf and number_format of a value that is not finite; array_flip warns on what it skips; the text of array_count_values; array_combine keys are the string of the key.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nan_to_string_concat_echo() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; echo $n, "|"; print $n; $s = "a" . $n; $s .= $n; $t = "v=$n"; $a = [$n]; $u = "v={$a[0]}"; echo "\n", $s, $t, $u, $n . $n, $n . 1.5, "\n";"##, r##"[E2:unexpected NAN value was coerced to string]NAN|[E2:unexpected NAN value was coerced to string]NAN[E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string]
aNANNANv=NANv=NAN[E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string]NANNAN[E2:unexpected NAN value was coerced to string]NAN1.5"##, 0);
}

#[test]
fn nan_to_string_builtins() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(implode(",", [$n, 1]), strval($n), (string)$n, sprintf("%s", $n), vsprintf("%s|%s", [$n, $n]), str_contains("NAN", $n), trim($n), strcmp($n, "NAN"), array_unique([$n, $n, "NAN"]), is_numeric("$n")); printf("%s", $n); print_r($n);"##, r##"[E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string][E2:unexpected NAN value was coerced to string]string(5) "NAN,1"
string(3) "NAN"
string(3) "NAN"
string(3) "NAN"
string(7) "NAN|NAN"
bool(true)
string(3) "NAN"
int(0)
array(1) {
  [0]=>
  float(NAN)
}
bool(false)
[E2:unexpected NAN value was coerced to string]NAN[E2:unexpected NAN value was coerced to string]NAN"##, 0);
}

#[test]
fn nan_to_string_silent_forms() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump($n == "abc", $n < "abc", json_encode(1.5), var_export($n, true), serialize($n), (int)1.5, in_array("NAN", [$n]), INF . "" . -INF, strlen(1.5)); var_dump($n);"##, r##"bool(false)
bool(false)
string(3) "1.5"
string(3) "NAN"
string(6) "d:NAN;"
int(1)
bool(false)
string(7) "INF-INF"
int(3)
float(NAN)"##, 0);
}

#[test]
fn sprintf_non_finite() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; foreach (['%e','%E','%.2e','%10e','%-10e|','%+e','%f','%F','%.1f','%5.1f','%05e','%e%%','%g','%G'] as $f) { echo $f, ' => ', sprintf($f, $n), ' ', sprintf($f, $i), ' ', sprintf($f, $m), "\n"; }"##, r##"%e => NaN INF -INF
%E => NaN INF -INF
%.2e => NaN INF -INF
%10e => NaN INF -INF
%-10e| => NaN| INF| -INF|
%+e => NaN INF -INF
%f => NaN INF -INF
%F => NaN INF -INF
%.1f => NaN INF -INF
%5.1f => NaN INF -INF
%05e => NaN INF -INF
%e%% => NaN% INF% -INF%
%g => NaN INF -INF
%G => NaN INF -INF"##, 0);
}

#[test]
fn number_format_non_finite() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(number_format($n), number_format($i), number_format($m), number_format($n, 2), number_format($i, 2, ',', '.'), number_format(-0.4), number_format(1234.5, 1));"##, r##"string(3) "nan"
string(3) "inf"
string(3) "inf"
string(3) "nan"
string(3) "inf"
string(1) "0"
string(7) "1,234.5""##, 0);
}

#[test]
fn array_flip_warns() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(array_flip([$n, 1.5, true, null, "a", 3]), array_flip(["x" => 1, "y" => "1"]));"##, r##"[E2:array_flip(): Can only flip string and integer values, entry skipped][E2:array_flip(): Can only flip string and integer values, entry skipped][E2:array_flip(): Can only flip string and integer values, entry skipped][E2:array_flip(): Can only flip string and integer values, entry skipped]array(2) {
  ["a"]=>
  int(4)
  [3]=>
  int(5)
}
array(1) {
  [1]=>
  string(1) "y"
}"##, 0);
}

#[test]
fn array_count_values_text() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(array_count_values([$n, 1.5, true, null, "a", 3, "a", []]));"##, r##"[E2:array_count_values(): Can only count string and integer values, entry skipped][E2:array_count_values(): Can only count string and integer values, entry skipped][E2:array_count_values(): Can only count string and integer values, entry skipped][E2:array_count_values(): Can only count string and integer values, entry skipped][E2:array_count_values(): Can only count string and integer values, entry skipped]array(2) {
  ["a"]=>
  int(2)
  [3]=>
  int(1)
}"##, 0);
}

#[test]
fn array_combine_string_keys() {
    check(r##"set_error_handler(function($no, $msg) { echo "[E$no:$msg]"; return true; }); $n = NAN; $i = INF; $m = -INF; var_dump(array_combine([$n, 1.5, true, null, "a", "7", 2], [1, 2, 3, 4, 5, 6, 7]));"##, r##"[E2:unexpected NAN value was coerced to string]array(7) {
  ["NAN"]=>
  int(1)
  ["1.5"]=>
  int(2)
  [1]=>
  int(3)
  [""]=>
  int(4)
  ["a"]=>
  int(5)
  [7]=>
  int(6)
  [2]=>
  int(7)
}"##, 0);
}
