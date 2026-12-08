//! The "Creation of dynamic property" deprecation carries the line of the
//! assignment itself, at global scope and inside a function (it used to take
//! the line of whatever op flushed it next, or line 1 in a function body).
use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn out(src: &str) -> String {
    let reg = registry();
    let o = run_source_with(b"t.php", src.as_bytes(), &reg).expect("lowers");
    assert!(o.fatal.is_none(), "unexpected fatal: {:?}", o.fatal);
    String::from_utf8(o.stdout).expect("utf8")
}

#[test]
fn dynamic_property_deprecation_uses_assignment_line() {
    let o = out("<?php\nclass A {}\n$a = new A;\n\n$a->o = 1;\nfunction t() {\n  $b = new A;\n\n  $b->p = 2;\n}\nt();\necho 'x';\n");
    assert!(o.contains("A::$o is deprecated in t.php on line 5"), "{o}");
    assert!(o.contains("A::$p is deprecated in t.php on line 9"), "{o}");
}
