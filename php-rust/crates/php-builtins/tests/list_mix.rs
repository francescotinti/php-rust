//! "Cannot mix [] and list()": Zend rejects a destructuring pattern nesting the
//! other syntax at compile time (checked against php 8.5); consistent nesting runs.
use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn fatal_of(src: &str) -> Option<String> {
    let o = run_source_with(b"t.php", src.as_bytes(), &registry()).expect("runs");
    o.fatal.map(|f| format!("{f:?}"))
}

#[test]
fn mixed_patterns_are_a_compile_error() {
    for src in [
        "<?php echo 'a'; list($a, [$b]) = [1, [2]];",
        "<?php echo 'a'; [$a, list($b)] = [1, [2]];",
        "<?php echo 'a'; list($a, list($b, [$c])) = [1, [2, [3]]];",
        "<?php echo 'a'; foreach ([[1, [2]]] as list($p, [$q])) {}",
    ] {
        let f = fatal_of(src).unwrap_or_else(|| panic!("no fatal for {src}"));
        assert!(f.contains("Cannot mix [] and list()"), "{src}: {f}");
    }
}

#[test]
fn consistent_nesting_runs() {
    let o = run_source_with(b"t.php", b"<?php [$a, [$b, [$c]]] = [1, [2, [3]]]; list($d, list($e)) = [4, [5]]; echo $a, $b, $c, $d, $e;", &registry()).expect("runs");
    assert!(o.fatal.is_none());
    assert_eq!(o.stdout, b"12345");
}

/// A write rooted in a constant/literal is Zend's compile error, not a run.
#[test]
fn temporary_write_target_is_a_compile_error() {
    for src in [
        "<?php enum E: int { case One = 1; } echo 'a'; E::One->value = 5;",
        "<?php const FOO = [1]; echo 'a'; FOO[0] = 2;",
        "<?php class K { const C = 1; } echo 'a'; K::C->x = 1;",
    ] {
        let f = fatal_of(src).unwrap_or_else(|| panic!("no fatal for {src}"));
        assert!(f.contains("Cannot use temporary expression in write context"), "{src}: {f}");
    }
}
