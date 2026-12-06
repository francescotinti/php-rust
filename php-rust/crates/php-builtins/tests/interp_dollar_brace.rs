//! `"${name}"` / `"${name[k]}"` interpolation (deprecated since PHP 8.2, still
//! valid in 8.5): reads `$name` / `$name[k]`, not a variable variable. The
//! oracle's compile-time deprecation isn't emitted by phpr (no lowering-time
//! diagnostics), so this is checked by value rather than in differential.rs.
use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn out(src: &str) -> String {
    let reg = registry();
    let o = run_source_with(b"t.php", src.as_bytes(), &reg).expect("lowers");
    assert!(o.fatal.is_none(), "unexpected fatal: {:?}", o.fatal);
    String::from_utf8(o.stdout).expect("utf8")
}

#[test]
fn dollar_brace_reads_the_named_variable() {
    assert_eq!(
        out(r#"<?php $name = 'W'; $a = ['x' => 1, 2 => 'two']; $k = 'x'; $n = 'name';
            function f() { $v = 'l'; return "${v}!"; }
            echo "${name}s|${a['x']}|${a[2]}|${a[$k]}|${$n}|", f(), <<<EOT
            |${name}
            EOT;"#),
        "Ws|1|two|1|W|l!|W"
    );
}
