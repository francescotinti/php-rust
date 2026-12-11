//! S-195, cure 71 — an internal function called through its name in a string is found in any case, like a user function.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c71_builtin_name_case_0() {
    check(r##"$a = [2, 1]; try { $r = array_map("TRIM", [" a"]); echo "#0 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("STRLEN", "ab"); echo "#1 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("Trim", " a"); echo "#2 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = (function () { $f = "StrLen"; return $f("ab"); })(); echo "#3 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = (function () { $f = "TRIM"; return $f(" a"); })(); echo "#4 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Count", [[1]]); echo "#5 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("STRVAL", [1]); echo "#6 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#0 none ["a"]
#1 none 2
#2 none "a"
#3 none 2
#4 none "a"
#5 none [1]
#6 none ["1"]"##, 0);
}

#[test]
fn c71_builtin_name_case_1() {
    check(r##"$a = [2, 1]; try { $r = is_callable("STRLEN"); echo "#7 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = is_callable("TRIM"); echo "#8 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = function_exists("STRLEN"); echo "#9 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Array_Sum", [[1, 2]]); echo "#10 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, "STRCMP"); echo "#11 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("IS_INT", [1]); echo "#12 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Get_Class", [new stdClass]); echo "#13 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#7 none true
#8 none true
#9 none true
#10 none [3]
#11 none true
#12 none [true]
#13 none ["stdClass"]"##, 0);
}

#[test]
fn c71_builtin_name_case_2() {
    check(r##"$f = "Str_Repeat"; echo $f("ab", 2), "|", call_user_func_array("STRTOUPPER", ["x"]), "|", implode(",", array_map("\\UCFIRST", ["a", "b"])), "|", var_export(function_exists("Array_Map"), true), "|", var_export(is_callable("NoSuchFn"), true);"##, r##"abab|X|A,B|true|false"##, 0);
}
