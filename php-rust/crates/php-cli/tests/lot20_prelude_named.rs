//! S-195, lot 20: unknown named parameters on prelude functions called by name
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn pn_n_a() {
    check(r##"foreach (["xml_set_object", "xml_get_error_code", "xml_parse", "iterator_apply", "xml_parser_set_option", "iterator_to_array", "xml_parser_create"] as $n) { echo $n, ": "; try { call_user_func_array($n, ["zzz"=>1]); echo "ran\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $n(...["zzz" => 1]); echo "ran\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"xml_set_object: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
xml_get_error_code: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
xml_parse: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
iterator_apply: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
xml_parser_set_option: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
iterator_to_array: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz
xml_parser_create: Error: Unknown named parameter $zzz
Error: Unknown named parameter $zzz"##, 0);
}

#[test]
fn pn_n_b() {
    check(r##"$p = xml_parser_create(); var_dump(call_user_func_array("xml_parse", ["data" => "<a/>", "parser" => $p, "is_final" => true]), call_user_func_array("iterator_to_array", ["preserve_keys" => false, "iterator" => new ArrayIterator(["x" => 1])])); $f = "iterator_count"; var_dump($f(...["iterator" => new ArrayIterator([1, 2])]));"##, r##"int(1)
array(1) {
  [0]=>
  int(1)
}
int(2)"##, 0);
}

#[test]
fn pn_n_c() {
    check(r##"set_error_handler(function ($n, $s) { echo "$n: $s\n"; return true; }); foreach ([["parser" => 1, "zzz_unknown" => 1], ["parser" => 1, "object" => 2, "zzz" => 3], ["object" => 1, "parser" => xml_parser_create(), "q" => 1]] as $a) { try { call_user_func_array("xml_set_object", $a); echo "ran\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"Error: Unknown named parameter $zzz_unknown
Error: Unknown named parameter $zzz
Error: Unknown named parameter $q"##, 0);
}
