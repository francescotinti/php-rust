//! S-195 p.85 — the `assert()` message prints the statements of a closure body as Zend does, and a by-reference
//! list pattern refuses a source that cannot hold a reference when it compiles.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p85_closure_body() {
    let script = r##"try { assert(0 && function() { $a = fn($x) => $x + 1; $b = function() use ($a) { return $a(1); }; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    $a = fn($x) => $x + 1;
    $b = function () use($a) {
        return $a(1);
    };
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_if_chains() {
    let script = r##"try { assert(0 && function() { if ($a) echo 1; else if ($b) echo 2; else if ($c) echo 3; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    if ($a) {
        echo 1;
    } else if ($b) {
        echo 2;
    } else if ($c) {
        echo 3;
    }
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_alt_syntax() {
    let script = r##"try { assert(0 && function() { for ($i = 0, $j = 1; $i < 3; $i++, $j--): echo $i; endfor; while ($x): $x--; endwhile; foreach ($a as $v): echo $v; endforeach; switch ($a): case 1: echo 1; endswitch; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    for ($i = 0, $j = 1; $i < 3; $i++, $j--) {
        echo $i;
    }
    while ($x) {
        $x--;
    }
    foreach ($a as $v) {
        echo $v;
    }
    switch ($a) {
        case 1:
            echo 1;
    }
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_static_global_echo() {
    let script = r##"try { assert(0 && function() { static $a = [1, 2], $b; global $x; echo "a$b", 1 + 2; return $a ?: null; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    static $a = [1, 2];
    static $b;
    global $x;
    echo "a$b";
    echo 1 + 2;
    return $a ?: null;
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_try() {
    let script = r##"try { assert(0 && function() { try { } catch (\Foo\Bar | namespace\Baz | Q $e) { } class B extends \A\C implements \D\E, namespace\F { use \T\U, V { \T\U::a insteadof \V; \T\U::b as protected c; d as final; e as f; } } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    try {
    } catch (Foo\Bar|Baz|Q $e) {
    }
    class B extends \A\C implements D\E, F {
        use T\U, V {
            T\U::a insteadof V;
            T\U::b as protected c;
            d;
            e as f;
        }
    }

})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_class() {
    let script = r##"try { assert(0 && function() { class B extends \A\C implements D { use T; public function __construct(public readonly int $a = 1, protected ?string $b = null) {} abstract protected function q(int|string $a, ...$rest): static; } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    class B extends \A\C implements D {
        use T;
        public function __construct(public int $a = 1, protected ?string $b = null) {
        }

        protected abstract function q(int|string $a, ...$rest): static;

    }

})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_function_do() {
    let script = r##"try { assert(0 && function() { function inner(array &$a = [], callable ...$f): ?int { return null; } do { $i++; } while ($i < 10); }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    function inner(array &$a = [], callable ...$f): ?int {
        return null;
    }

    do {
        $i++;
    } while ($i < 10);
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_labels_blocks() {
    let script = r##"try { assert(0 && function() { L: goto L; break 2; continue; { { echo 1; } } ; ; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    L:
    goto L;
    break 2;
    continue;
    echo 1;
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_strings_lists() {
    let script = r##"try { assert(0 && function() { $s = `ls $dir`; $t = "a{$b}c ${d} $e[0] $f->g"; list(, $a, list($b)) = $c; [$a => $b, "k" => [$c]] = $d; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    $s = `ls $dir`;
    $t = "a{$b}c $d {$e[0]} {$f->g}";
    [, $a, [$b]] = $c;
    [$a => $b, 'k' => [$c]] = $d;
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_yield() {
    let script = r##"try { assert(0 && static function &(int $a): void { yield; yield $a; $x = yield $k => $v; $y = (yield) + 1; print "x"; exit(1); }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && static function &(int $a): void {
    yield ;
    yield $a;
    $x = (yield $k => $v);
    $y = (yield ) + 1;
    print 'x';
    \exit(1);
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_attributes() {
    let script = r##"try { assert(0 && function() { #[Attr(1)] function f() {} #[A, B(x: 2)] class C { #[D] const X = 1; #[E] public function m(#[F] $p) {} } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    #[Attr(1)]
    function f() {
    }

    #[A, B(x: 2)]
    class C {
        #[D]
        public const X = 1;
        #[E]
        public function m(#[F] $p) {
        }

    }

})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_members() {
    let script = r##"try { assert(0 && function() { class P { public private(set) int $a = 1; final public const A = 1; private const B = 2; protected static $c = [1, 2 => 3]; var $d; static function s() { return static::class; } } }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    class P {
        public private(set) int $a = 1;
        public const A = 1;
        private const B = 2;
        protected static $c = [1, 2 => 3];
        public $d;
        public static function s() {
            return static::class;
        }

    }

})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_names() {
    let script = r##"try { assert(0 && function() { $a = new \A\B; $b = \A\B::c(); $c = namespace\f(); $d = $x instanceof \Y; function q(\A\B|namespace\C $p): \D {} }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    $a = new \A\B();
    $b = \A\B::c();
    $c = namespace\f();
    $d = $x instanceof \Y;
    function q(\A\B|namespace\C $p): \D {
    }

})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_misc() {
    let script = r##"try { assert(0 && function() { throw new E; unset($a[1], $b->c); isset($a, $b); empty($a); include "x.php"; require_once $f; echo __LINE__, __CLASS__; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"assert(0 && function () {
    throw new E();
    unset($a[1]);
    unset($b->c);
    isset($a) && isset($b);
    empty($a);
    include('x.php');
    require_once($f);
    echo __LINE__;
    echo __CLASS__;
})"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_list_ref_const() {
    let script = r##"const FOO = 10;
[&$f] = FOO;"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot assign reference to non referenceable value in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_list_ref_literal() {
    let script = r##"[[&$f]] = [1];"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot assign reference to non referenceable value in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p85_list_ref_ok() {
    let script = r##"$a = [1]; [&$f] = ($a); $f = 9; var_dump($a); $o = new stdClass; $o->p = [1]; [&$g] = $o->p; $g = 5; var_dump($o);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"array(1) {
  [0]=>
  &int(9)
}
object(stdClass)#1 (1) {
  ["p"]=>
  array(1) {
    [0]=>
    &int(5)
  }
}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
