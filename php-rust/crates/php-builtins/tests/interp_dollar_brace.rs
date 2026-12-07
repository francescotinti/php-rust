//! `"${name}"` / `"${name[k]}"` interpolation (deprecated since PHP 8.2, still
//! valid in 8.5): reads `$name` / `$name[k]`, not a variable variable. The
//! compile-time deprecations (one per `${…}`, ahead of the output; checked
//! against php 8.5) come first, then the values.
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
        concat!(
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 2\n",
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 3\n",
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 3\n",
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 3\n",
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 3\n",
            "\nDeprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in t.php on line 3\n",
            "\nDeprecated: Using ${var} in strings is deprecated, use {$var} instead in t.php on line 4\n",
            "Ws|1|two|1|W|l!|W"
        )
    );
}
