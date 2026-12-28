//! S-195, lot 76: RecursiveIteratorIterator walks its tree one element at a time (levels, hooks, CATCH_GET_CHILD) and RecursiveTreeIterator draws it.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn recursive_iterator_iterator_walks_lazily_with_its_hooks_and_levels() {
    check(r##"class RA extends RecursiveArrayIterator {
  function hasChildren(): bool { $r = parent::hasChildren(); echo "hc(", $this->key(), ")=", $r ? 'y' : 'n', " "; if (X::$f === 1 && $this->key() === 'b') throw new Exception('hasChildren'); return $r; }
  function getChildren(): ?RecursiveArrayIterator { echo "gc(", $this->key(), ") "; if (X::$f === 2) throw new Exception('getChildren'); return parent::getChildren(); }
  function rewind(): void { echo "rw "; parent::rewind(); } function next(): void { echo "nx "; parent::next(); }
}
class X { static $f = 0; }
class H extends RecursiveIteratorIterator {
  function beginIteration(): void { echo "<BI> "; } function endIteration(): void { echo "<EI> "; }
  function beginChildren(): void { echo "<BC", $this->getDepth(), "> "; } function endChildren(): void { echo "<EC", $this->getDepth(), "> "; }
  function nextElement(): void { echo "<NE> "; }
  function callHasChildren(): bool { echo "<CH> "; return parent::callHasChildren(); }
  function callGetChildren(): RecursiveIterator { echo "<CG> "; return parent::callGetChildren(); }
}
$data = ['a' => 1, 'b' => ['c' => 2, 'd' => ['e' => 3], 'f' => []], 'g' => 4];
function run($n, $it, $max = 40) { echo "#$n: "; try { $c = 0; foreach ($it as $k => $v) { echo "[", $it->getDepth(), ":$k=>", is_array($v) ? 'A' : $v, "] "; if (++$c >= $max) break; } } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(); } echo "\n"; }
foreach ([0, 1, 2] as $mode) { foreach ([-1, 0, 1] as $md) { $i = new RecursiveIteratorIterator(new RA($data), $mode); $i->setMaxDepth($md); run("m$mode d$md", $i); } }
foreach ([0, 1, 2] as $mode) { run("H m$mode", new H(new RA($data), $mode)); }
foreach ([1, 2] as $f) { foreach ([0, 16] as $fl) { foreach ([0, 1, 2] as $mode) { X::$f = $f; run("f$f fl$fl m$mode", new RecursiveIteratorIterator(new RA($data), $mode, $fl)); } } } X::$f = 0;
$i = new RecursiveIteratorIterator(new RecursiveArrayIterator($data), 1);
var_dump($i->valid(), $i->getDepth(), get_class($i->getInnerIterator()), $i->getSubIterator(1), $i->getMaxDepth(), $i->callHasChildren());
$i->rewind(); $i->next(); $i->next(); var_dump($i->key(), $i->current(), $i->getDepth(), $i->getSubIterator() === $i->getInnerIterator(), $i->getSubIterator(0) === $i->getInnerIterator(), $i->getSubIterator(-1), $i->getSubIterator(5), $i->callHasChildren(), $i->getInnerIterator()->getArrayCopy(), $i->count(), $i->getArrayCopy());
try { $i->nope(); } catch (Error $e) { echo $e->getMessage(), "|", $e->getTraceAsString(), "\n"; }
try { $i->setMaxDepth(-2); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; } $i->setMaxDepth(3); var_dump($i->getMaxDepth());
$i->next(); $i->next(); $i->next(); $i->next(); var_dump($i->valid(), $i->key()); $i->next(); var_dump($i->valid(), $i->getDepth()); $i->next(); var_dump($i->valid());
$i->rewind(); var_dump($i->key(), $i->getDepth());
foreach ([[new ArrayIterator([1])], [new ArrayObject([1, [2]])], [5]] as $a) { try { $x = new RecursiveIteratorIterator(...$a); echo "ok ", iterator_count($x), "\n"; } catch (Throwable $e) { echo get_class($e), ':', preg_replace('/ in \S+ on line \d+.*/', '', $e->getMessage()), "\n"; } }
class Agg implements IteratorAggregate { function __construct(private $r) {} function getIterator(): Traversable { return $this->r; } }
run('agg', new RecursiveIteratorIterator(new Agg(new RecursiveArrayIterator([1, [2, 3]]))));
class U extends RecursiveIteratorIterator { function __construct() {} }
foreach (['valid', 'key', 'current', 'next', 'getDepth', 'getInnerIterator', 'getSubIterator', 'callHasChildren', 'callGetChildren', 'getMaxDepth'] as $m) { try { var_dump((new U)->$m()); } catch (Throwable $e) { echo $m, ' ', get_class($e), ':', $e->getMessage(), "\n"; } }
class BadKids implements RecursiveIterator { private $i = 0; function current(): mixed { return $this->i; } function key(): mixed { return $this->i; } function next(): void { $this->i++; } function rewind(): void { $this->i = 0; } function valid(): bool { return $this->i < 2; } function hasChildren(): bool { return true; } function getChildren(): ?RecursiveIterator { return null; } }
run('bad', new RecursiveIteratorIterator(new BadKids));
var_dump(iterator_to_array(new RecursiveIteratorIterator(new RecursiveArrayIterator([1, [2, [3, 4]], 5])), false));
var_dump(iterator_to_array(new RecursiveIteratorIterator(new RecursiveArrayIterator(['x' => ['y' => 1], 'z' => 2]), RecursiveIteratorIterator::SELF_FIRST)));
$o = new stdClass; $o->p = 1; run('obj', new RecursiveIteratorIterator(new RecursiveArrayIterator(['a' => $o, 'b' => [1]], RecursiveArrayIterator::CHILD_ARRAYS_ONLY), 1));
$d = sys_get_temp_dir() . '/r76m_' . getmypid(); mkdir("$d/a/b", 0777, true); touch("$d/a/b/f1"); touch("$d/a/f2"); touch("$d/f3");
foreach ([0, 1, 2] as $mode) { $r = []; $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::SKIP_DOTS), $mode); foreach ($it as $p => $f) { $r[] = $it->getDepth() . ':' . $it->getSubPathname() . ':' . $it->getSubPath() . ':' . $f->getFilename() . ':' . substr($p, strlen($d)) . ':' . ($it->getInnerIterator() instanceof RecursiveDirectoryIterator ? 'R' : '?'); } sort($r); echo implode(' ', $r), "\n"; }
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d, FilesystemIterator::SKIP_DOTS), 2); foreach ($it as $f) { $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname()); } rmdir($d); var_dump(file_exists($d));
"##, r##"#m0 d-1: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y gc(d) rw hc(e)=n [2:e=>3] nx nx hc(f)=y gc(f) rw nx nx hc(g)=n [0:g=>4] nx 
#m0 d0: rw hc(a)=n [0:a=>1] nx hc(b)=y nx hc(g)=n [0:g=>4] nx 
#m0 d1: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y nx hc(f)=y nx nx hc(g)=n [0:g=>4] nx 
#m1 d-1: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y [1:d=>A] gc(d) rw hc(e)=n [2:e=>3] nx nx hc(f)=y [1:f=>A] gc(f) rw nx nx hc(g)=n [0:g=>4] nx 
#m1 d0: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#m1 d1: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y [1:d=>A] nx hc(f)=y [1:f=>A] nx nx hc(g)=n [0:g=>4] nx 
#m2 d-1: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y gc(d) rw hc(e)=n [2:e=>3] nx [1:d=>A] nx hc(f)=y gc(f) rw [1:f=>A] nx [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#m2 d0: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#m2 d1: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) rw hc(c)=n [1:c=>2] nx hc(d)=y [1:d=>A] nx hc(f)=y [1:f=>A] nx [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#H m0: rw <BI> <CH> hc(a)=n <NE> [0:a=>1] nx <CH> hc(b)=y <CG> gc(b) rw <BC1> <CH> hc(c)=n <NE> [1:c=>2] nx <CH> hc(d)=y <CG> gc(d) rw <BC2> <CH> hc(e)=n <NE> [2:e=>3] nx <EC2> nx <CH> hc(f)=y <CG> gc(f) rw <BC2> <EC2> nx <EC1> nx <CH> hc(g)=n <NE> [0:g=>4] nx <EI> 
#H m1: rw <BI> <CH> hc(a)=n <NE> [0:a=>1] nx <CH> hc(b)=y <NE> [0:b=>A] <CG> gc(b) rw <BC1> <CH> hc(c)=n <NE> [1:c=>2] nx <CH> hc(d)=y <NE> [1:d=>A] <CG> gc(d) rw <BC2> <CH> hc(e)=n <NE> [2:e=>3] nx <EC2> nx <CH> hc(f)=y <NE> [1:f=>A] <CG> gc(f) rw <BC2> <EC2> nx <EC1> nx <CH> hc(g)=n <NE> [0:g=>4] nx <EI> 
#H m2: rw <BI> <CH> hc(a)=n <NE> [0:a=>1] nx <CH> hc(b)=y <CG> gc(b) rw <BC1> <CH> hc(c)=n <NE> [1:c=>2] nx <CH> hc(d)=y <CG> gc(d) rw <BC2> <CH> hc(e)=n <NE> [2:e=>3] nx <EC2> <NE> [1:d=>A] nx <CH> hc(f)=y <CG> gc(f) rw <BC2> <EC2> <NE> [1:f=>A] nx <EC1> <NE> [0:b=>A] nx <CH> hc(g)=n <NE> [0:g=>4] nx <EI> 
#f1 fl0 m0: rw hc(a)=n [0:a=>1] nx hc(b)=y Exception:hasChildren
#f1 fl0 m1: rw hc(a)=n [0:a=>1] nx hc(b)=y Exception:hasChildren
#f1 fl0 m2: rw hc(a)=n [0:a=>1] nx hc(b)=y Exception:hasChildren
#f1 fl16 m0: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#f1 fl16 m1: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#f1 fl16 m2: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] nx hc(g)=n [0:g=>4] nx 
#f2 fl0 m0: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) Exception:getChildren
#f2 fl0 m1: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] gc(b) Exception:getChildren
#f2 fl0 m2: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) Exception:getChildren
#f2 fl16 m0: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) nx hc(g)=n [0:g=>4] nx 
#f2 fl16 m1: rw hc(a)=n [0:a=>1] nx hc(b)=y [0:b=>A] gc(b) nx hc(g)=n [0:g=>4] nx 
#f2 fl16 m2: rw hc(a)=n [0:a=>1] nx hc(b)=y gc(b) nx hc(g)=n [0:g=>4] nx 
bool(true)
int(0)
string(22) "RecursiveArrayIterator"
NULL
bool(false)
bool(false)
string(1) "c"
int(2)
int(1)
bool(true)
bool(false)
NULL
NULL
bool(false)
array(3) {
  ["c"]=>
  int(2)
  ["d"]=>
  array(1) {
    ["e"]=>
    int(3)
  }
  ["f"]=>
  array(0) {
  }
}
int(3)
array(3) {
  ["c"]=>
  int(2)
  ["d"]=>
  array(1) {
    ["e"]=>
    int(3)
  }
  ["f"]=>
  array(0) {
  }
}
Call to undefined method RecursiveIteratorIterator::nope()|#0 {main}
ValueError:RecursiveIteratorIterator::setMaxDepth(): Argument #1 ($maxDepth) must be greater than or equal to -1
int(3)
bool(true)
string(1) "g"
bool(false)
int(0)
bool(false)
string(1) "a"
int(0)
InvalidArgumentException:An instance of RecursiveIterator or IteratorAggregate creating it is required
InvalidArgumentException:An instance of RecursiveIterator or IteratorAggregate creating it is required
TypeError:RecursiveIteratorIterator::__construct(): Argument #1 ($iterator) must be of type object, int given
#agg: [0:0=>1] [1:0=>2] [1:1=>3] 
valid Error:The U instance wasn't initialized properly
key Error:The U instance wasn't initialized properly
current Error:The U instance wasn't initialized properly
next Error:The U instance wasn't initialized properly
getDepth Error:The U instance wasn't initialized properly
getInnerIterator Error:The U instance wasn't initialized properly
getSubIterator Error:The U instance wasn't initialized properly
callHasChildren Error:The U instance wasn't initialized properly
callGetChildren Error:The U instance wasn't initialized properly
getMaxDepth Error:The U instance wasn't initialized properly
#bad: UnexpectedValueException:Objects returned by RecursiveIterator::getChildren() must implement RecursiveIterator
array(5) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
  [3]=>
  int(4)
  [4]=>
  int(5)
}
array(3) {
  ["x"]=>
  array(1) {
    ["y"]=>
    int(1)
  }
  ["y"]=>
  int(1)
  ["z"]=>
  int(2)
}
#obj: [0:a=>Error:Object of class stdClass could not be converted to string
0:f3::f3:/f3:R 1:a/f2:a:f2:/a/f2:R 2:a/b/f1:a/b:f1:/a/b/f1:R
0:a::a:/a:R 0:f3::f3:/f3:R 1:a/b:a:b:/a/b:R 1:a/f2:a:f2:/a/f2:R 2:a/b/f1:a/b:f1:/a/b/f1:R
0:a::a:/a:R 0:f3::f3:/f3:R 1:a/b:a:b:/a/b:R 1:a/f2:a:f2:/a/f2:R 2:a/b/f1:a/b:f1:/a/b/f1:R
bool(false)
"##, 0);
}

#[test]
fn recursive_tree_iterator_draws_the_tree() {
    check(r##"$tree = ['a' => ['b' => 1, 'c' => ['d' => 2]], 'e' => 3, 'f' => [['x'], 'y']];
foreach ([8, 0, 4, 12] as $fl) { foreach ([1, 0, 2] as $mode) { echo "-- T fl$fl m$mode\n"; $t = new RecursiveTreeIterator(new RecursiveArrayIterator($tree), $fl, CachingIterator::CATCH_GET_CHILD, $mode); foreach ($t as $k => $v) { echo "[$k] => ", is_array($v) ? 'ARR' : $v, " | ", $t->getPrefix(), "|", $t->getEntry(), "|", $t->getPostfix(), "|", $t->getDepth(), "\n"; } } }
$t = new RecursiveTreeIterator(new RecursiveArrayIterator($tree));
foreach ([0 => 'L', 1 => 'M', 2 => 'm', 3 => 'E', 4 => 'e', 5 => 'R'] as $p => $s) { $t->setPrefixPart($p, $s); } $t->setPostfix('<P'); foreach ($t as $k => $v) { echo "$k => $v\n"; }
foreach ([-1, 6] as $p) { try { $t->setPrefixPart($p, 'x'); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; } }
try { new RecursiveTreeIterator(new ArrayIterator([])); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
$t = new RecursiveTreeIterator(new RecursiveArrayIterator([1, [new stdClass]])); try { foreach ($t as $k => $v) { echo "$k => $v\n"; } } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
var_dump($t instanceof RecursiveIteratorIterator, $t instanceof OuterIterator, get_class($t->getInnerIterator()), RecursiveTreeIterator::BYPASS_KEY, RecursiveTreeIterator::PREFIX_RIGHT);
"##, r##"-- T fl8 m1
[a] => |-Array | |-|Array||0
[b] => | |-1 | | |-|1||1
[c] => | \-Array | | \-|Array||1
[d] => |   \-2 | |   \-|2||2
[e] => |-3 | |-|3||0
[f] => \-Array | \-|Array||0
[0] =>   |-Array |   |-|Array||1
[0] =>   | \-x |   | \-|x||2
[1] =>   \-y |   \-|y||1
-- T fl8 m0
[b] => | |-1 | | |-|1||1
[d] => |   \-2 | |   \-|2||2
[e] => |-3 | |-|3||0
[0] =>   | \-x |   | \-|x||2
[1] =>   \-y |   \-|y||1
-- T fl8 m2
[b] => | |-1 | | |-|1||1
[d] => |   \-2 | |   \-|2||2
[c] => | \-Array | | \-|Array||1
[a] => |-Array | |-|Array||0
[e] => |-3 | |-|3||0
[0] =>   | \-x |   | \-|x||2
[0] =>   |-Array |   |-|Array||1
[1] =>   \-y |   \-|y||1
[f] => \-Array | \-|Array||0
-- T fl0 m1
[|-a] => |-Array | |-|Array||0
[| |-b] => | |-1 | | |-|1||1
[| \-c] => | \-Array | | \-|Array||1
[|   \-d] => |   \-2 | |   \-|2||2
[|-e] => |-3 | |-|3||0
[\-f] => \-Array | \-|Array||0
[  |-0] =>   |-Array |   |-|Array||1
[  | \-0] =>   | \-x |   | \-|x||2
[  \-1] =>   \-y |   \-|y||1
-- T fl0 m0
[| |-b] => | |-1 | | |-|1||1
[|   \-d] => |   \-2 | |   \-|2||2
[|-e] => |-3 | |-|3||0
[  | \-0] =>   | \-x |   | \-|x||2
[  \-1] =>   \-y |   \-|y||1
-- T fl0 m2
[| |-b] => | |-1 | | |-|1||1
[|   \-d] => |   \-2 | |   \-|2||2
[| \-c] => | \-Array | | \-|Array||1
[|-a] => |-Array | |-|Array||0
[|-e] => |-3 | |-|3||0
[  | \-0] =>   | \-x |   | \-|x||2
[  |-0] =>   |-Array |   |-|Array||1
[  \-1] =>   \-y |   \-|y||1
[\-f] => \-Array | \-|Array||0
-- T fl4 m1
[|-a] => ARR | |-|Array||0
[| |-b] => 1 | | |-|1||1
[| \-c] => ARR | | \-|Array||1
[|   \-d] => 2 | |   \-|2||2
[|-e] => 3 | |-|3||0
[\-f] => ARR | \-|Array||0
[  |-0] => ARR |   |-|Array||1
[  | \-0] => x |   | \-|x||2
[  \-1] => y |   \-|y||1
-- T fl4 m0
[| |-b] => 1 | | |-|1||1
[|   \-d] => 2 | |   \-|2||2
[|-e] => 3 | |-|3||0
[  | \-0] => x |   | \-|x||2
[  \-1] => y |   \-|y||1
-- T fl4 m2
[| |-b] => 1 | | |-|1||1
[|   \-d] => 2 | |   \-|2||2
[| \-c] => ARR | | \-|Array||1
[|-a] => ARR | |-|Array||0
[|-e] => 3 | |-|3||0
[  | \-0] => x |   | \-|x||2
[  |-0] => ARR |   |-|Array||1
[  \-1] => y |   \-|y||1
[\-f] => ARR | \-|Array||0
-- T fl12 m1
[a] => ARR | |-|Array||0
[b] => 1 | | |-|1||1
[c] => ARR | | \-|Array||1
[d] => 2 | |   \-|2||2
[e] => 3 | |-|3||0
[f] => ARR | \-|Array||0
[0] => ARR |   |-|Array||1
[0] => x |   | \-|x||2
[1] => y |   \-|y||1
-- T fl12 m0
[b] => 1 | | |-|1||1
[d] => 2 | |   \-|2||2
[e] => 3 | |-|3||0
[0] => x |   | \-|x||2
[1] => y |   \-|y||1
-- T fl12 m2
[b] => 1 | | |-|1||1
[d] => 2 | |   \-|2||2
[c] => ARR | | \-|Array||1
[a] => ARR | |-|Array||0
[e] => 3 | |-|3||0
[0] => x |   | \-|x||2
[0] => ARR |   |-|Array||1
[1] => y |   \-|y||1
[f] => ARR | \-|Array||0
a => LERArray<P
b => LMER1<P
c => LMeRArray<P
d => LMmeR2<P
e => LER3<P
f => LeRArray<P
0 => LmERArray<P
0 => LmMeRx<P
1 => LmeRy<P
ValueError:RecursiveTreeIterator::setPrefixPart(): Argument #1 ($part) must be a RecursiveTreeIterator::PREFIX_* constant
ValueError:RecursiveTreeIterator::setPrefixPart(): Argument #1 ($part) must be a RecursiveTreeIterator::PREFIX_* constant
TypeError:RecursiveCachingIterator::__construct(): Argument #1 ($iterator) must be of type RecursiveIterator, ArrayIterator given
0 => |-1
1 => \-Array

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7
Error:Object of class stdClass could not be converted to string
bool(true)
bool(true)
string(24) "RecursiveCachingIterator"
int(8)
int(5)
"##, 0);
}
