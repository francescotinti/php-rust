//! Differential test: evaluator stdout vs the real PHP 8.5.7 CLI (the oracle).
//!
//! The corpus is curated to be warning-free and deterministic, so stdout fully
//! captures observable behaviour (diagnostic rendering is step 9). Each snippet
//! is bare PHP (no `<?php` tag): the oracle runs it via `php -r`, and our
//! evaluator runs it wrapped in `<?php`.
//!
//! The oracle binary is `$PHP_ORACLE` or `/tmp/php-src/sapi/cli/php`; if neither
//! exists the test is skipped (it is not built in every environment).

use std::path::Path;
use std::process::Command;

use php_runtime::run_source;

/// Warning-free snippets exercising the Tier 1 evaluator surface.
const CORPUS: &[&str] = &[
    // arithmetic + integer/float result types
    "echo 1 + 2;",
    "echo 10 - 3 * 2;",
    "echo 2 ** 16;",
    "echo 7 / 2;",
    "echo 8 / 4;",
    "echo 17 % 5;",
    "echo -17 % 5;",
    "echo 17 % -5;",
    "echo (1 + 2) * 3;",
    "echo 2 + 3 * 4 - 1;",
    "echo -5;",
    "echo - -5;",
    "echo +5;",
    // float formatting (precision=14)
    "echo 0.1 + 0.2;",
    "echo 1 / 3;",
    "echo 10 / 3;",
    "echo 1.5e3;",
    "echo 100000000000000.0;",
    "echo 0.0001;",
    // bit ops
    "echo 6 & 3;",
    "echo 6 | 1;",
    "echo 6 ^ 3;",
    "echo ~5;",
    "echo 1 << 4;",
    "echo 256 >> 2;",
    // string concat + coercion
    "echo 'a' . 'b' . 'c';",
    "echo 'x' . 1 . 2.5;",
    "echo 'n' . true . false . 'm';",
    "echo '3' + 4;",
    "echo '3.5' + '1.5';",
    "echo '10' . '20';",
    // comparisons
    "echo (1 < 2) ? 't' : 'f';",
    "echo (2 <= 2) ? 't' : 'f';",
    "echo (3 > 2) ? 't' : 'f';",
    "echo (2 >= 3) ? 't' : 'f';",
    "echo 1 <=> 2;",
    "echo 2 <=> 2;",
    "echo 3 <=> 2;",
    "echo (2 == 2.0) ? 't' : 'f';",
    "echo (2 === 2.0) ? 't' : 'f';",
    "echo ('9' < '10') ? 't' : 'f';",
    "echo ('abc' == 'abc') ? 't' : 'f';",
    // boolean / logical
    "echo true && false ? 't' : 'f';",
    "echo true || false ? 't' : 'f';",
    "echo (1 xor 0) ? 't' : 'f';",
    "echo !0 ? 't' : 'f';",
    // casts
    "echo (int)3.9;",
    "echo (int)'42abc';",
    "echo (float)'1.5';",
    "echo (string)42;",
    "echo (int)true;",
    // variables + assignment
    "$x = 5; $y = $x * 2; echo $y;",
    "echo $x = 7;",
    "$x = 10; $x += 5; $x *= 2; echo $x;",
    "$s = 'a'; $s .= 'b'; echo $s;",
    "$x = 5; echo $x++; echo '/'; echo $x;",
    "$x = 5; echo ++$x; echo '/'; echo $x;",
    // control flow
    "$x = 3; if ($x > 5) echo 'a'; elseif ($x > 2) echo 'b'; else echo 'c';",
    "$i = 1; $s = 0; while ($i <= 5) { $s += $i; $i++; } echo $s;",
    "$i = 0; do { echo $i; $i++; } while ($i < 3);",
    "for ($i = 0; $i < 4; $i++) { echo $i; }",
    "for ($i = 0; $i < 5; $i++) { if ($i % 2 == 0) continue; echo $i; }",
    "for ($i = 0; $i < 3; $i++) { for ($j = 0; $j < 3; $j++) { if ($j == 1) break 2; echo $i; echo $j; } } echo 'X';",
    "echo 0 ?: 'z';",
    "echo 5 ?: 'z';",
    "$n = 10; $f = 1; for ($k = 2; $k <= $n; $k++) { $f *= $k; } echo $f;",
    // arrays: build, index, append, nested
    "$a = [1, 2, 3]; echo $a[0] + $a[2];",
    "$a = []; $a[] = 'x'; $a[] = 'y'; echo $a[0]; echo $a[1];",
    "$a = ['k' => 5, 'j' => 6]; echo $a['k'] * $a['j'];",
    "$a = [5 => 'a']; $a[] = 'b'; echo $a[6];",
    "$a['x']['y'] = 7; echo $a['x']['y'];",
    "$a = [1, 2]; $b = $a; $b[0] = 99; echo $a[0]; echo '/'; echo $b[0];",
    "$a = [1]; $a[0] += 41; echo $a[0];",
    // foreach
    "foreach ([1, 2, 3] as $v) { echo $v; }",
    "foreach (['a' => 1, 'b' => 2] as $k => $v) { echo $k; echo $v; }",
    "$s = 0; foreach ([10, 20, 30] as $v) { $s += $v; } echo $s;",
    // switch
    "switch (2) { case 1: echo 'a'; break; case 2: echo 'b'; break; default: echo 'd'; }",
    "switch (1) { case 1: echo 'a'; case 2: echo 'b'; break; case 3: echo 'c'; }",
    "switch (9) { case 1: echo 'a'; break; default: echo 'd'; }",
    "switch ('1') { case 1: echo 'hit'; break; }",
    // match
    "echo match (2) { 1, 2 => 'lo', 3 => 'hi' };",
    "echo match (5) { 1 => 'a', default => 'def' };",
    "echo match ('1') { 1 => 'int', '1' => 'str' };",
    // isset / empty / unset
    "$a = [1, 0]; echo isset($a[0]) ? 'y' : 'n'; echo isset($a[9]) ? 'y' : 'n';",
    "$a = ['z' => 0]; echo empty($a['z']) ? 'e' : 'f';",
    "$a = [1, 2]; unset($a[0]); echo isset($a[0]) ? 'y' : 'n'; echo $a[1];",
    "$a = []; echo $a['missing'] ?? 'def';",
    // variable variables: unset and quiet reads (Blade component prologue)
    "function f() { $k = 'a-b'; $$k = $$k ?? 'd'; echo $$k, isset($$k) ? 'y' : 'n', empty(${'zz'}) ? 'e' : 'f'; unset($$k); echo isset(${'a-b'}) ? 'y' : 'n'; } f();",
    "class D { function __destruct() { echo 'dtor'; } } function g() { $a = new D; $k = 'a'; echo 'pre'; unset($$k, $k); echo 'post'; } function h() { $n = 'a'; $a = 1; unset($$n); echo isset($a) ? 'y' : 'n'; } g(); h();",
    // trace frames name the declaring class (scope), not the receiver's
    "class A { function f() { return function () { throw new Exception('x'); }; } function g() { throw new Exception('y'); } } class B extends A {} try { ((new B)->f())(); } catch (Exception $e) { echo $e->getTrace()[0]['class']; } try { (new B)->g(); } catch (Exception $e) { echo $e->getTrace()[0]['class']; }",
    // closures in nested traits keep their own indices; $closure->__invoke
    "trait TD { public function d() { return (static fn () => 'd')(); } } trait TO { use TD; public static function u() { return [static fn ($x) => 'u' . $x]; } } class C { use TO; } echo (new C)->d(), C::u()[0](1); $f = fn ($a) => $a * 2; echo $f->__invoke(3), call_user_func([$f, '__invoke'], 4), (Closure::fromCallable([$f, '__invoke']))(5);",
    // isset/empty on static props: quiet for undeclared/private, lazy array defaults
    "class A { public static $a = ['k' => 1]; private static $p = 2; public static $n = null; static function t() { $k = 'a'; return [isset(static::$factory), isset(self::$p), isset(static::$a['k']), isset(static::$a['z']), empty(static::$n), empty(self::$zz), isset(static::${$k})]; } } class B extends A { static $factory = 'F'; static function u() { return [isset(self::$p), isset(parent::$a['k']), isset(static::$factory)]; } } foreach ([A::t(), B::t(), B::u(), [isset(A::$a), isset(A::$p), isset(A::$zz), isset(A::$n), isset(A::$a, B::$factory)]] as $r) { foreach ($r as $b) { echo $b ? 1 : 0; } echo ' '; }",
    // zend_highlight markup
    "echo highlight_string(\"<?php\\n// c & <b>\\nclass A { const X = 1.5; function f(\\$x) { return \\\"a \\$x\\\" . 'q' . __LINE__; } } ?> tail\", true);",
    // Stringable subjects of preg_* convert via __toString
    "class S { function __toString(): string { return 'abc'; } } echo preg_match('/b/', new S), preg_replace('/b/', 'x', new S), implode(',', preg_split('/b/', new S)), preg_quote(new S);",
];

fn oracle_path() -> Option<String> {
    if let Ok(p) = std::env::var("PHP_ORACLE") {
        if Path::new(&p).exists() {
            return Some(p);
        }
    }
    // Project oracle first (the reference build every gate uses), then the
    // legacy /tmp build.
    for default in ["/opt/homebrew/opt/php/bin/php", "/tmp/php-src/sapi/cli/php"] {
        if Path::new(default).exists() {
            return Some(default.to_string());
        }
    }
    None
}

fn oracle_stdout(php: &str, code: &str) -> Vec<u8> {
    let output = Command::new(php)
        .arg("-n") // ignore php.ini → deterministic defaults (precision=14)
        .arg("-r")
        .arg(code)
        .output()
        .expect("spawn oracle");
    output.stdout
}

#[test]
fn evaluator_matches_oracle() {
    let Some(php) = oracle_path() else {
        // Audit Sol 2026-07-30 P1.2: senza oracle questo test era un
        // FALSO VERDE (return = "ok" senza confronti). Ora fallisce
        // forte; PHPR_ALLOW_MISSING_ORACLE=1 e' l'escape ESPLICITO
        // per ambienti senza oracle (CI job non-differential).
        if std::env::var_os("PHPR_ALLOW_MISSING_ORACLE").is_some() {
            eprintln!("SKIPPED-BY-ENV: differential senza oracle");
            return;
        }
        panic!("PHP oracle non trovato: set PHP_ORACLE (o installa l'oracle brew); PHPR_ALLOW_MISSING_ORACLE=1 per saltare ESPLICITAMENTE");
};

    let mut mismatches = Vec::new();
    for code in CORPUS {
        let expected = oracle_stdout(&php, code);

        let wrapped = format!("<?php {code}");
        let got = match run_source(b"diff.php", wrapped.as_bytes()) {
            Ok(o) if o.fatal.is_none() => o.stdout,
            Ok(o) => {
                mismatches.push(format!("{code}\n  evaluator fatal: {:?}", o.fatal));
                continue;
            }
            Err(e) => {
                mismatches.push(format!("{code}\n  lower error: {e}"));
                continue;
            }
        };

        if got != expected {
            mismatches.push(format!(
                "{code}\n  oracle:    {:?}\n  evaluator: {:?}",
                String::from_utf8_lossy(&expected),
                String::from_utf8_lossy(&got)
            ));
        }
    }

    assert!(
        mismatches.is_empty(),
        "{} / {} differential mismatches:\n{}",
        mismatches.len(),
        CORPUS.len(),
        mismatches.join("\n")
    );
}

// A-AH29 (Council WP-83): force-link mimalloc — php_types::memcensus mi_*
// externs resolve only against it in mem-census test builds (dev-dep only).
use mimalloc as _;
