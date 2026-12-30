//! S-195, lot 88: generators — `yield from` streams an Iterator, a call yielded by reference, by-reference foreach over
//! an aggregate's generator, first-class callables of Generator methods, the first resume of a generator its delegator
//! started, and its rewind. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn yield_from_streams_an_iterator_step_by_step() {
    check(
        r#"class I implements Iterator { private $i = 0; function current(): mixed { echo "current\n"; return $this->i; } function key(): mixed { echo "key\n"; if ($this->i === 1) { throw new Exception("second key"); } return $this->i; } function next(): void { echo "next\n"; $this->i++; } function rewind(): void { echo "rewind\n"; } function valid(): bool { echo "valid\n"; return $this->i < 3; } function __destruct() { echo "iterator dies\n"; } }
function g() { try { yield from new I; } catch (Exception $e) { echo "caught ", $e->getMessage(), "\n"; yield from ['a' => 7]; } }
foreach (g() as $k => $v) { echo "got $k => $v\n"; }
echo "end\n";"#,
        r#"rewind
valid
current
key
got 0 => 0
next
valid
current
key
iterator dies
caught second key
got a => 7
end
"#,
        0,
    );
}

#[test]
fn a_call_is_yielded_by_reference_when_it_returns_one() {
    check(
        r#"function &same(&$v) { return $v; }
function byval(&$v) { return $v; }
class A { static function &sm(&$v) { return $v; } function &m(&$v) { return $v; } }
function &gen(&$v) { yield same($v); yield A::sm($v); yield (new A)->m($v); yield byval($v); }
$x = "a";
foreach (gen($x) as &$r) { $r .= "+"; }
var_dump($x);"#,
        r#"Notice: Only variable references should be yielded by reference in Command line code on line 4
string(4) "a+++"
"#,
        0,
    );
}

#[test]
fn foreach_by_reference_walks_the_generator_of_an_aggregate() {
    check(
        r#"class T implements IteratorAggregate { public $d = [1, 2, 3]; function &getIterator(): Traversable { foreach ($this->d as $k => &$v) { yield $k => $v; } } }
class U implements IteratorAggregate { function __construct(public $t) {} function getIterator(): Traversable { return $this->t; } }
class V implements IteratorAggregate { function getIterator(): Traversable { yield 1; } }
$t = new T;
foreach ($t as &$v) { $v *= -1; }
unset($v);
foreach (new U($t) as $k => &$v) { $v += $k; }
unset($v);
echo implode(",", $t->d), "\n";
$w = new V;
try { foreach ($w as &$v) {} } catch (Exception $e) { echo $e->getMessage(), "\n"; }"#,
        r#"-1,-1,-1
You can only iterate a generator by-reference if it declared that it yields by-reference
"#,
        0,
    );
}

#[test]
fn a_generator_method_makes_a_first_class_callable() {
    check(
        r#"function g() { $x = yield 1; echo "sent $x\n"; yield 2; return 3; }
$g = g();
$current = $g->current(...); $send = $g->send(...); $valid = Closure::fromCallable([$g, 'valid']);
var_dump($current(), $send('s'), $valid(), $current instanceof Closure);
try { $g->nope(...); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
try { Closure::fromCallable([$g, 'nope']); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"#,
        r#"sent s
int(1)
int(2)
bool(true)
bool(true)
Error: Call to undefined method Generator::nope()
TypeError: Failed to create closure from callable: class Generator does not have a method "nope"
"#,
        0,
    );
}

#[test]
fn a_generator_started_by_its_delegator_keeps_its_first_value_once() {
    check(
        r#"function gen() { yield 1; yield 2; yield 3; }
function from($g) { yield from $g; }
$g1 = gen(); $g2 = from($g1); $g3 = from($g2);
var_dump($g3->current());
$g2->next(); var_dump($g2->current());
$g2->next(); var_dump($g2->current());
$h = from(from(gen()));
foreach ($h as $v) { var_dump($v); }"#,
        r#"int(1)
int(1)
int(2)
int(1)
int(2)
int(3)
"#,
        0,
    );
}

#[test]
fn a_generator_started_by_its_delegator_cannot_be_rewound() {
    check(
        r#"function gen() { yield 1; yield 2; }
function from($g) { yield from $g; }
$g1 = gen(); $g2 = from($g1);
var_dump($g2->current());
try { $g1->rewind(); echo "rewound\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
try { foreach ($g1 as $v) { var_dump($v); } } catch (Exception $e) { echo $e->getMessage(), "\n"; }
$h = from(gen()); $h->rewind();
foreach ($h as $v) { var_dump($v); }"#,
        r#"int(1)
Cannot rewind a generator that was already run
Cannot rewind a generator that was already run
int(1)
int(2)
"#,
        0,
    );
}
