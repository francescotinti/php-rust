//! S-195, lot 20: xml_set_*_handler() with non-callable strings, xml_set_object() deprecation
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn xh_x_a() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } function c($p, $d) { echo "cdata $d\n"; } } function fs($p, $n, $a) { echo "fs $n\n"; } function fe($p, $n) { echo "fe $n\n"; } $p = xml_parser_create(); foreach ([["s", "e"], ["s", "fe"], ["fs", "e"], ["", ""], [null, null], ["fs", "fe"], ["nope", "fe"], ["fs", "nope"], [[new T, "s"], "nope"]] as $a) { try { var_dump(xml_set_element_handler($p, ...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #2 ($start_handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #2 ($start_handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #3 ($end_handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #2 ($start_handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #3 ($end_handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #3 ($end_handler) an object must be set via xml_set_object() to be able to lookup method"##, 0);
}

#[test]
fn xh_x_b() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } function c($p, $d) { echo "cdata $d\n"; } } function fs($p, $n, $a) { echo "fs $n\n"; } function fe($p, $n) { echo "fe $n\n"; } $p = xml_parser_create(); @xml_set_object($p, new T); foreach ([["s", "e"], ["s", "fe"], ["", "e"], ["nope", "e"], ["s", "nope"], ["fs", "fe"]] as $a) { try { var_dump(xml_set_element_handler($p, ...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } xml_parse($p, "<a>x</a>", true);"##, r##"8192: Function xml_set_object() is deprecated since 8.4, provide a proper method callable to xml_set_*_handler() functions @1
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #2 ($start_handler) method T::nope() does not exist
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_element_handler(): Argument #3 ($end_handler) method T::nope() does not exist
bool(true)
fs A
fe A"##, 0);
}

#[test]
fn xh_x_c() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } function c($p, $d) { echo "cdata $d\n"; } } function fs($p, $n, $a) { echo "fs $n\n"; } function fe($p, $n) { echo "fe $n\n"; } $p = xml_parser_create(); @xml_set_object($p, new T); foreach (["xml_set_character_data_handler", "xml_set_processing_instruction_handler", "xml_set_default_handler", "xml_set_start_namespace_decl_handler", "xml_set_end_namespace_decl_handler"] as $f) foreach (["c", "nope", "", null, "fe"] as $h) { try { var_dump($f($p, $h)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"8192: Function xml_set_object() is deprecated since 8.4, provide a proper method callable to xml_set_*_handler() functions @1
8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_character_data_handler(): Argument #2 ($handler) method T::nope() does not exist
8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)
8192: xml_set_processing_instruction_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_processing_instruction_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_processing_instruction_handler(): Argument #2 ($handler) method T::nope() does not exist
8192: xml_set_processing_instruction_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)
8192: xml_set_default_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_default_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_default_handler(): Argument #2 ($handler) method T::nope() does not exist
8192: xml_set_default_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)
8192: xml_set_start_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_start_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_start_namespace_decl_handler(): Argument #2 ($handler) method T::nope() does not exist
8192: xml_set_start_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)
8192: xml_set_end_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
8192: xml_set_end_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_end_namespace_decl_handler(): Argument #2 ($handler) method T::nope() does not exist
8192: xml_set_end_namespace_decl_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn xh_x_d() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } function c($p, $d) { echo "cdata $d\n"; } } function fs($p, $n, $a) { echo "fs $n\n"; } function fe($p, $n) { echo "fe $n\n"; } $p = xml_parser_create(); foreach (["xml_set_character_data_handler", "xml_set_default_handler"] as $f) foreach (["c", "", "fe"] as $h) { try { var_dump($f($p, $h)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } xml_set_element_handler($p, "fs", "fe"); xml_parse($p, "<a><b/></a>", true);"##, r##"8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_character_data_handler(): Argument #2 ($handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
8192: xml_set_default_handler(): Passing non-callable strings is deprecated since 8.4 @1
ValueError: xml_set_default_handler(): Argument #2 ($handler) an object must be set via xml_set_object() to be able to lookup method
8192: xml_set_default_handler(): Passing non-callable strings is deprecated since 8.4 @1
bool(true)
bool(true)
fs A
fs B
fe B
fe A"##, 0);
}

#[test]
fn xh_x_e() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } function c($p, $d) { echo "cdata $d\n"; } } function fs($p, $n, $a) { echo "fs $n\n"; } function fe($p, $n) { echo "fe $n\n"; } $p = xml_parser_create(); xml_set_object($p, new T); xml_set_element_handler($p, "s", "e"); xml_set_character_data_handler($p, "c"); xml_parse($p, "<a>hi<b/></a>", true);"##, r##"8192: Function xml_set_object() is deprecated since 8.4, provide a proper method callable to xml_set_*_handler() functions @1
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
8192: xml_set_character_data_handler(): Passing non-callable strings is deprecated since 8.4 @1
start A
cdata hi
start B
end B
end A"##, 0);
}

#[test]
fn xh_xso_a() {
    check(r##"class T {} $p = xml_parser_create(); $t = new T; var_dump(xml_set_object($p, $t)); echo "ok\n";"##, r##"Deprecated: Function xml_set_object() is deprecated since 8.4, provide a proper method callable to xml_set_*_handler() functions in Command line code on line 1
bool(true)
ok"##, 0);
}

#[test]
fn xh_xso_b() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "$n: $s @$l\n"; return true; }); class T { function s($p, $n, $a) { echo "start $n\n"; } function e($p, $n) { echo "end $n\n"; } } $p = xml_parser_create(); xml_set_object($p, new T); xml_set_element_handler($p, "s", "e"); xml_parse($p, "<a><b/></a>", true);"##, r##"8192: Function xml_set_object() is deprecated since 8.4, provide a proper method callable to xml_set_*_handler() functions @1
8192: xml_set_element_handler(): Passing non-callable strings is deprecated since 8.4 @1
start A
start B
end B
end A"##, 0);
}
