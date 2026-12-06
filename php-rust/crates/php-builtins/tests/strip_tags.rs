//! `strip_tags()` with `$allowed_tags` (ext/standard/string.c `php_strip_tags_ex`
//! + `php_tag_find`); expected strings are the php 8.5 oracle's byte for byte.
//! Own file: tests/builtins.rs sits at its `loc_dente` cap (REGOLE §8).
use php_builtins::registry;
use php_runtime::vm::run_source_with;

fn out(src: &str) -> String {
    let reg = registry();
    let o = run_source_with(b"t.php", src.as_bytes(), &reg).expect("lowers");
    assert!(o.fatal.is_none(), "unexpected fatal: {:?}", o.fatal);
    String::from_utf8(o.stdout).expect("utf8")
}

#[test]
fn strip_tags_allowed_tags() {
    // `</b>`, `<BR/>` and `<b class=…>` normalise to `<b>`/`<br>` for the lookup.
    assert_eq!(out("<?php echo strip_tags('<p>a<BR/>b</p><b x=\"1\">c</b>', '<br><b>');"), "a<BR/>b<b x=\"1\">c</b>");
    assert_eq!(out("<?php echo strip_tags('<i>a</i><b>b</b>', ['I']);"), "<i>a</i>b");
    // Inner `<`/`>` of a kept tag are dropped, like Zend's tag buffer.
    assert_eq!(out("<?php echo strip_tags('<b title=\">\">x</b>', '<b>');"), "<b title=\"\">x</b>");
}
