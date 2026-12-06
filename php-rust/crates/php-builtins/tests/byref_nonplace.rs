//! By-reference arguments that are not places (zend_compile_args, php 8.5 oracle):
//! a call result runs on the temporary after `Notice: Only variables should be
//! passed by reference`; any other expression is evaluated, then throws the
//! catchable Error. Own file: tests/builtins.rs sits at its `loc_dente` cap.
use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn out_diags(src: &str) -> (String, Vec<String>) {
    let reg = registry();
    let o = run_source_with(b"t.php", src.as_bytes(), &reg).expect("lowers");
    assert!(o.fatal.is_none(), "unexpected fatal: {:?}", o.fatal);
    let warns = o.diags.iter().map(|d| d.message().to_string()).collect();
    (String::from_utf8(o.stdout).expect("utf8"), warns)
}

const NOTICE: &str = "Only variables should be passed by reference";

#[test]
fn call_result_is_sent_with_a_notice() {
    let (o, d) = out_diags(
        "<?php function f() { return [3, 4]; } function byr(&$x) { $x[] = 1; return count($x); }
         echo end(f()), array_pop(f()), end(explode(',', 'a,b,c')), byr(f()), current(f());",
    );
    // Diagnostics are flushed into stdout, in order, at the call site.
    let line = format!("\nNotice: {NOTICE} in t.php on line 2\n");
    assert_eq!(o, format!("{line}4{line}4{line}c{line}33"), "current() is by value: no notice");
    assert!(d.is_empty() || d.iter().all(|m| m == NOTICE));
}

#[test]
fn other_non_places_throw_after_evaluation() {
    let (o, _) = out_diags(
        "<?php try { echo end([1, 2]); } catch (Error $e) { echo $e->getMessage(), '|'; }
         try { array_shift($a = [5, 6]); } catch (Error $e) { echo $e->getMessage(), json_encode($a); }",
    );
    assert_eq!(
        o,
        "end(): Argument #1 ($array) could not be passed by reference|\
         array_shift(): Argument #1 ($array) could not be passed by reference[5,6]"
    );
}
