//! S-195, lot 75: the SPL file classes dump their state and judge their arguments, ArrayObject/ArrayIterator serialize like the engine,
//! wrap an object without copying it and judge their offsets, and the dual iterators fetch once per position.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn spl_file_classes_dump_their_state_and_judge_their_arguments() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $i = new SplFileInfo('/x/y.txt'); t(fn() => print_r($i, true)); t(fn() => new SplFileInfo("a\0b")); t(fn() => new DirectoryIterator('')); t(fn() => new DirectoryIterator("a\0b")); t(fn() => new FilesystemIterator('')); t(fn() => new RecursiveDirectoryIterator('')); $o = new SplTempFileObject(); t(fn() => print_r($o, true)); t(fn() => clone $o); t(fn() => new SplFileObject('php://memory', [])); t(fn() => new SplFileObject("a\0b")); $o->fwrite("12 ab\n34 cd\n"); $o->rewind(); t(fn() => $o->fscanf('%d %s')); t(function () use ($o) { $n = $o->fscanf('%d %s', $x, $y); return [$n, $x, $y]; }); t(fn() => [FilesystemIterator::CURRENT_MODE_MASK, FilesystemIterator::KEY_MODE_MASK, FilesystemIterator::OTHER_MODE_MASK]); class D extends DirectoryIterator { function __construct() {} } foreach (['valid', 'key', 'current', 'isDot', 'rewind', 'next'] as $m) { t(fn() => (new D)->$m()); } class I2 extends SplFileInfo { function __construct() {} } t(fn() => (new I2)->isDir()); t(fn() => (string) new I2); t(fn() => (new I2)->getPathname()); $d = new DirectoryIterator('/'); t(fn() => $d->__construct('/')); t(fn() => $d->seek(100000) ?? $d->valid()); $f = new FilesystemIterator('/'); t(fn() => $f->seek(100000));"##, r##"'SplFileInfo Object
(
    [pathName:SplFileInfo:private] => /x/y.txt
    [fileName:SplFileInfo:private] => y.txt
)
'
ValueError: SplFileInfo::__construct(): Argument #1 ($filename) must not contain any null bytes
ValueError: DirectoryIterator::__construct(): Argument #1 ($directory) must not be empty
ValueError: DirectoryIterator::__construct(): Argument #1 ($directory) must not contain any null bytes
ValueError: FilesystemIterator::__construct(): Argument #1 ($directory) must not be empty
ValueError: RecursiveDirectoryIterator::__construct(): Argument #1 ($directory) must not be empty
'SplTempFileObject Object
(
    [pathName:SplFileInfo:private] => php://temp
    [fileName:SplFileInfo:private] => php://temp
    [openMode:SplFileObject:private] => wb
    [delimiter:SplFileObject:private] => ,
    [enclosure:SplFileObject:private] => "
)
'
Error: Trying to clone an uncloneable object of class SplTempFileObject
TypeError: SplFileObject::__construct(): Argument #2 ($mode) must be of type string, array given
ValueError: SplFileObject::__construct(): Argument #1 ($filename) must not contain any null bytes
[12,"ab"]
[2,34,"cd"]
[240,3840,28672]
Error: Object not initialized
Error: Object not initialized
Error: Object not initialized
Error: Object not initialized
Error: Object not initialized
Error: Object not initialized
Error: Object not initialized
''
''
Error: Directory object is already initialized
OutOfBoundsException: Seek position 100000 is out of range
OutOfBoundsException: Seek position 100000 is out of range
"##, 0);
}

#[test]
fn spl_file_info_names_follow_the_rule_of_the_engine() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } foreach (['a.txt', '/file', 'dir/.htaccess', 'a/b/', '/', 'x/y.tar.gz', '', 'php://memory', 'a//b', '.hidden', 'a/b///', 'noext', 'dir.d/noext'] as $p) { $i = new SplFileInfo($p); t(fn() => [$i->getPathname(), $i->getPath(), $i->getFilename(), $i->getBasename(), $i->getBasename('.txt'), $i->getExtension(), (string) $i]); } $t = new SplTempFileObject(); t(fn() => [$t->getFilename(), $t->getPath(), $t->getPathname(), $t->getExtension()]); $m = new SplFileObject('php://memory', 'r+'); t(fn() => [$m->getFilename(), $m->getPath(), $m->getPathname()]);"##, r##"["a.txt","","a.txt","a.txt","a","txt","a.txt"]
["\/file","","\/file","file","file","","\/file"]
["dir\/.htaccess","dir",".htaccess",".htaccess",".htaccess","htaccess","dir\/.htaccess"]
["a\/b","a","b","b","b","","a\/b"]
["\/","","\/","","","","\/"]
["x\/y.tar.gz","x","y.tar.gz","y.tar.gz","y.tar.gz","gz","x\/y.tar.gz"]
["","","","","","",""]
["php:\/\/memory","php:\/","memory","memory","memory","","php:\/\/memory"]
["a\/\/b","a\/","b","b","b","","a\/\/b"]
[".hidden","",".hidden",".hidden",".hidden","hidden",".hidden"]
["a\/b","a","b","b","b","","a\/b"]
["noext","","noext","noext","noext","","noext"]
["dir.d\/noext","dir.d","noext","noext","noext","","dir.d\/noext"]
["php:\/\/temp","","php:\/\/temp",""]
["memory","php:\/","php:\/\/memory"]
"##, 0);
}

#[test]
fn spl_file_info_stat_getters_throw_on_a_missing_file() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $i = new SplFileInfo('/nonexistent-lot75/zz'); foreach (['getSize', 'getPerms', 'getMTime', 'getATime', 'getCTime', 'getInode', 'getOwner', 'getGroup', 'getType', 'getLinkTarget'] as $m) { t(fn() => $i->$m()); } t(fn() => [$i->isFile(), $i->isDir(), $i->isLink(), $i->isReadable(), $i->isWritable(), $i->isExecutable(), $i->getRealPath()]);"##, r##"RuntimeException: SplFileInfo::getSize(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getPerms(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getMTime(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getATime(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getCTime(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getInode(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getOwner(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getGroup(): stat failed for /nonexistent-lot75/zz
RuntimeException: SplFileInfo::getType(): Lstat failed for /nonexistent-lot75/zz
RuntimeException: Unable to read link /nonexistent-lot75/zz, error: No such file or directory
[false,false,false,false,false,false,false]
"##, 0);
}

#[test]
fn filesystem_iterator_follow_symlinks_has_the_value_of_the_engine() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } t(fn() => [FilesystemIterator::FOLLOW_SYMLINKS, FilesystemIterator::SKIP_DOTS, FilesystemIterator::UNIX_PATHS, FilesystemIterator::KEY_AS_FILENAME, FilesystemIterator::CURRENT_AS_SELF]); $f = new FilesystemIterator('/'); $f->setFlags(FilesystemIterator::FOLLOW_SYMLINKS | 1); t(fn() => $f->getFlags()); t(fn() => (new FilesystemIterator('/', 0xFFFFF))->getFlags()); t(fn() => (new RecursiveDirectoryIterator('/', FilesystemIterator::FOLLOW_SYMLINKS))->getFlags());"##, r##"[16384,4096,8192,256,16]
16384
32752
16384
"##, 0);
}

#[test]
fn array_object_and_array_iterator_serialize_like_the_engine() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class AO extends ArrayObject { public $p = 5; } $a = new AO(['x' => 1, 2]); t(fn() => serialize($a)); t(fn() => $a->serialize()); t(fn() => $a->__serialize()); $u = unserialize(serialize($a)); t(fn() => [get_class($u), $u->getArrayCopy(), $u->p, $u->getFlags()]); $i = new ArrayIterator([1, 2], 1); t(fn() => serialize($i)); t(fn() => $i->serialize()); t(fn() => $i->__serialize()); $b = new ArrayObject; t(fn() => $b->unserialize('x:i:2;a:1:{i:0;i:7;};m:a:0:{}')); t(fn() => [$b->getArrayCopy(), $b->getFlags()]); t(fn() => $b->unserialize('x:i:0;a:1:{i:0;i:7;}')); t(fn() => $b->unserialize('junk')); t(fn() => $b->unserialize('')); t(fn() => count(unserialize('C:11:"ArrayObject":21:{x:i:0;a:0:{};m:a:0:{}}'))); t(fn() => $b->__unserialize([0, [4, 5], ['q' => 1], 'ArrayIterator'])); t(fn() => [$b->getArrayCopy(), $b->getIteratorClass()]); t(fn() => $b->__unserialize([0])); t(fn() => $b->__unserialize(['x', [], []])); $s = new ArrayObject(new ArrayObject([1])); t(fn() => serialize($s));"##, r##"'O:2:"AO":4:{i:0;i:0;i:1;a:2:{s:1:"x";i:1;i:0;i:2;}i:2;a:1:{s:1:"p";i:5;}i:3;N;}'
'x:i:0;a:2:{s:1:"x";i:1;i:0;i:2;};m:a:1:{s:1:"p";i:5;}'
[0,{"x":1,"0":2},{"p":5},null]
["AO",{"x":1,"0":2},5,0]
'O:13:"ArrayIterator":4:{i:0;i:1;i:1;a:2:{i:0;i:1;i:1;i:2;}i:2;a:0:{}i:3;N;}'
'x:i:1;a:2:{i:0;i:1;i:1;i:2;};m:a:0:{}'
[1,[1,2],[],null]
NULL
[[7],2]
UnexpectedValueException: Error at offset 20 of 20 bytes
UnexpectedValueException: Error at offset 0 of 4 bytes
NULL
0

Deprecated: Creation of dynamic property ArrayObject::$q is deprecated in Command line code on line 1
NULL
[[4,5],"ArrayIterator"]
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Incomplete or ill-typed serialization data

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
'O:11:"ArrayObject":4:{i:0;i:0;i:1;O:11:"ArrayObject":4:{i:0;i:0;i:1;a:1:{i:0;i:1;}i:2;a:0:{}i:3;N;}i:2;a:0:{}i:3;N;}'
"##, 0);
}

#[test]
fn array_object_over_an_object_reads_and_writes_that_object() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class P { public $a = 1; protected $b = 2; private $c = 3; public $n; } $p = new P; $o = @new ArrayObject($p); t(fn() => [count($o), isset($o['a']), isset($o['b']), $o['a'], $o->offsetExists('zz')]); $o['n'] = 9; unset($o['a']); t(fn() => get_object_vars($p)); t(fn() => $o->getArrayCopy()); t(fn() => json_encode($o)); t(fn() => array_keys((array) $o)); $r = []; foreach ($o as $k => $v) { $r[] = "$k=$v"; } t(fn() => $r); t(fn() => print_r($o, true)); $c = clone $o; $c['n'] = 1; t(fn() => $p->n); $w = @new ArrayObject($o); $w['n'] = 4; t(fn() => $p->n); $it = $o->getIterator(); t(fn() => [get_class($it), count($it), iterator_to_array($it)]); class K { public $v; function __destruct() { echo "gone\n"; } } $h = new stdClass; $h->k = new K; $ao = @new ArrayObject($h); unset($ao['k']); echo "after\n"; t(fn() => new ArrayObject(1, 2, 3, 4)); t(fn() => $o->exchangeArray([7])); t(fn() => $o->getArrayCopy());"##, r##"[2,true,false,1,false]
{"n":9}
{"\u0000*\u0000b":2,"\u0000P\u0000c":3,"n":9}
'{"n":9}'
["\u0000*\u0000b","\u0000P\u0000c","n"]
["n=9"]
'ArrayObject Object
(
    [storage:ArrayObject:private] => P Object
        (
            [b:protected] => 2
            [c:P:private] => 3
            [n] => 9
        )

)
'
9
4
["ArrayIterator",1,{"n":4}]
gone
after
ArgumentCountError: ArrayObject::__construct() expects at most 3 arguments, 4 given
{"\u0000*\u0000b":2,"\u0000P\u0000c":3,"n":4}
[7]
"##, 0);
}

#[test]
fn array_object_judges_its_offsets_and_locks_while_sorting() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $a = new ArrayObject(['x' => 1]); set_error_handler(function ($n, $s) { echo "E: $s\n"; return true; }); t(fn() => $a['nope']); t(fn() => $a[5]); t(fn() => $a->offsetGet('q')); foreach ([[], new stdClass, 1.5, true] as $k) { t(fn() => $a[$k] ?? 'd'); t(function () use ($a, $k) { $a[$k] = 1; return 'set'; }); t(function () use ($a, $k) { unset($a[$k]); return 'unset'; }); } $s = new ArrayObject([3, 1, 2]); t(fn() => $s->uasort(function ($x, $y) use ($s) { try { $s[] = 9; } catch (Error $e) { echo $e->getMessage(), "\n"; } return $x <=> $y; })); t(fn() => $s->getArrayCopy()); $si = new ArrayIterator([3, 1, 2]); t(fn() => $si->uksort(function ($x, $y) use ($si) { try { unset($si[0]); } catch (Error $e) { echo $e->getMessage(), "\n"; } return $x <=> $y; })); $f = new ArrayObject([], 3); t(fn() => [(new ArrayObject($f))->getFlags(), (new ArrayIterator($f))->getFlags(), $f->getIterator()->getFlags(), (new ArrayObject($f, 0))->getFlags()]); $ri = new RecursiveArrayIterator([[1], new stdClass], RecursiveArrayIterator::CHILD_ARRAYS_ONLY); t(fn() => [$ri->hasChildren(), $ri->next(), $ri->hasChildren()]);"##, r##"E: Undefined array key "nope"
NULL
E: Undefined array key 5
NULL
E: Undefined array key "q"
NULL
TypeError: Cannot access offset of type array in isset or empty
TypeError: Cannot access offset of type array on ArrayObject
TypeError: Cannot unset offset of type array on ArrayObject
TypeError: Cannot access offset of type stdClass in isset or empty
TypeError: Cannot access offset of type stdClass on ArrayObject
TypeError: Cannot unset offset of type stdClass on ArrayObject
E: Implicit conversion from float 1.5 to int loses precision
'd'
E: Implicit conversion from float 1.5 to int loses precision
'set'
E: Implicit conversion from float 1.5 to int loses precision
'unset'
'd'
'set'
'unset'
Modification of ArrayObject during sorting is prohibited
Modification of ArrayObject during sorting is prohibited
Modification of ArrayObject during sorting is prohibited
true
{"1":1,"2":2,"0":3}
Modification of ArrayObject during sorting is prohibited
Modification of ArrayObject during sorting is prohibited
true
E: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants
E: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants
E: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants
[3,3,3,0]
[true,null,false]
"##, 0);
}

#[test]
fn dual_iterators_fetch_once_and_call_the_inner_iterator_in_the_order_of_the_engine() {
    check(r##"class L implements Iterator { private $i = 0; function __construct(private $a, private $n = 'L') {}
  function rewind(): void { echo "{$this->n}.rewind "; $this->i = 0; } function valid(): bool { echo "{$this->n}.valid "; return $this->i < count($this->a); }
  function current(): mixed { echo "{$this->n}.current "; return $this->a[$this->i]; } function key(): mixed { echo "{$this->n}.key "; return $this->i; }
  function next(): void { echo "{$this->n}.next "; $this->i++; } }
function run($n, $it, $max = 12) { echo "#$n: "; try { $c = 0; foreach ($it as $k => $v) { echo "[$k=>$v] "; if (++$c >= $max) break; } } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(); } echo "\n"; }
function g() { echo "g0 "; yield 'a' => 1; echo "g1 "; yield 'b' => 2; echo "g2 "; }
run(1, new IteratorIterator(new L([1, 2, 3])));
$i = new IteratorIterator(new L([1, 2])); var_dump($i->valid(), $i->current(), $i->key()); $i->rewind(); var_dump($i->valid(), $i->current(), $i->key()); $i->next(); $i->next(); var_dump($i->valid(), $i->current(), $i->key()); echo "\n";
run(2, new IteratorIterator(g()));
run(3, new CallbackFilterIterator(new L([1, 2, 3, 4]), function ($v, $k, $it) { echo "cb($v,$k," . get_class($it) . ") "; return $v % 2 == 0; }));
class F2 extends FilterIterator { function accept(): bool { echo "accept "; return $this->current() > 1; } }
run(4, new F2(new L([1, 2, 3])));
run(5, new LimitIterator(new L([1, 2, 3, 4, 5]), 1, 2));
run(6, new LimitIterator(new ArrayIterator([1, 2, 3, 4, 5]), 2));
$l = new LimitIterator(new L([1, 2, 3, 4, 5]), 1, 3); $l->rewind(); echo "\n"; var_dump($l->seek(3), $l->current(), $l->getPosition()); try { $l->seek(0); } catch (Exception $e) { echo get_class($e), ':', $e->getMessage(), "\n"; } try { $l->seek(4); } catch (Exception $e) { echo get_class($e), ':', $e->getMessage(), "\n"; } var_dump($l->valid());
$l = new LimitIterator(new ArrayIterator([1, 2, 3, 4, 5]), 1, 3); $l->rewind(); var_dump($l->seek(2), $l->current(), $l->key(), $l->seek(1), $l->current());
run(7, new NoRewindIterator(new L([1, 2, 3])));
$n = new NoRewindIterator(new L([1, 2, 3])); var_dump($n->current(), $n->current()); $n->next(); var_dump($n->key(), $n->current()); echo "\n";
run(8, new InfiniteIterator(new L([1, 2])), 5);
run(9, new InfiniteIterator(new L([])), 5);
$ap = new AppendIterator; var_dump($ap->valid(), $ap->current(), $ap->key(), $ap->getInnerIterator(), $ap->getIteratorIndex());
$ap->append(new L([1, 2], 'A')); echo "\n"; $ap->append(new L([], 'E')); $ap->append(new L([3], 'B')); echo "\n";
run(10, $ap); var_dump($ap->getIteratorIndex(), $ap->valid()); run(11, $ap, 2); var_dump($ap->getIteratorIndex(), get_class($ap->getInnerIterator()), $ap->current(), $ap->key()); echo "\n";
$ap->append(new L([9], 'C')); echo "\n"; $ap->next(); $ap->next(); echo "\n"; var_dump($ap->current(), $ap->getIteratorIndex(), count($ap->getArrayIterator()));
run(12, new CachingIterator(new L([1, 2, 3])));
$c = new CachingIterator(new L(['x', 'y'])); $c->rewind(); echo "\n"; var_dump($c->hasNext(), (string) $c, $c->current()); $c->next(); echo "\n"; var_dump($c->hasNext(), $c->valid()); $c->next(); echo "\n"; var_dump($c->valid(), $c->current());
class U extends IteratorIterator { function __construct() {} }
foreach (['rewind', 'valid', 'current', 'key', 'next', 'getInnerIterator'] as $m) { try { (new U)->$m(); echo "$m ok\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ':', $e->getMessage(), "\n"; } }
class U2 extends AppendIterator { function __construct() {} function p() { parent::__construct(); } }
foreach (['rewind', 'valid', 'current', 'key', 'next', 'getInnerIterator', 'getIteratorIndex', 'getArrayIterator'] as $m) { try { (new U2)->$m(); echo "$m ok\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ':', $e->getMessage(), "\n"; } }
$u = new U2; $u->p(); try { $u->p(); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
class U3 extends IteratorIterator { function again($i) { parent::__construct($i); } }
try { (new U3(new ArrayIterator([])))->again(new ArrayIterator([])); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
class U4 extends LimitIterator { function again($i) { parent::__construct($i); } }
try { (new U4(new ArrayIterator([])))->again(new ArrayIterator([])); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
class T implements Iterator { private $i = 0; function rewind(): void { $this->i = 0; } function valid(): bool { return $this->i < 3; } function current(): mixed { if ($this->i == 1) throw new Exception('boo'); return $this->i; } function key(): mixed { return $this->i; } function next(): void { $this->i++; } }
$t = new IteratorIterator(new T); $t->rewind(); var_dump($t->current()); try { $t->next(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } var_dump($t->valid(), $t->current(), $t->key()); $t->next(); var_dump($t->valid(), $t->current());
$agg = new ArrayObject([5, 6]); run(13, new IteratorIterator($agg));
var_dump(iterator_to_array(new LimitIterator(new InfiniteIterator(new ArrayIterator(['a', 'b'])), 0, 5), false));
var_dump(iterator_count(new IteratorIterator(new ArrayIterator([1, 2, 3]))), (new AppendIterator) instanceof IteratorIterator);
try { (new IteratorIterator(new ArrayIterator([])))->nope(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
var_dump((new IteratorIterator(new ArrayIterator([3, 1])))->count());
class RF extends RecursiveFilterIterator { function accept(): bool { return $this->hasChildren() || $this->current() > 1; } }
foreach (new RecursiveIteratorIterator(new RF(new RecursiveArrayIterator([1, [1, 2, [3]], 4]))) as $k => $v) echo "$k=>$v ";
foreach (new ParentIterator(new RecursiveArrayIterator([1, [1, 2], 4, [5]])) as $k => $v) echo "P$k ";
echo "\n";
"##, r##"#1: L.rewind L.valid L.current L.key [0=>1] L.next L.valid L.current L.key [1=>2] L.next L.valid L.current L.key [2=>3] L.next L.valid 
bool(false)
NULL
NULL
L.rewind L.valid L.current L.key bool(true)
int(1)
int(0)
L.next L.valid L.current L.key L.next L.valid bool(false)
NULL
NULL

#2: g0 [a=>1] g1 [b=>2] g2 
#3: L.rewind L.valid L.current L.key cb(1,0,L) L.next L.valid L.current L.key cb(2,1,L) [1=>2] L.next L.valid L.current L.key cb(3,2,L) L.next L.valid L.current L.key cb(4,3,L) [3=>4] L.next L.valid 
#4: L.rewind L.valid L.current L.key accept L.next L.valid L.current L.key accept [1=>2] L.next L.valid L.current L.key accept [2=>3] L.next L.valid 
#5: L.rewind L.valid L.next L.valid L.valid L.current L.key [1=>2] L.next L.valid L.current L.key [2=>3] L.next 
#6: [2=>3] [3=>4] [4=>5] 
L.rewind L.valid L.next L.valid L.valid L.current L.key 
L.valid L.next L.valid L.next L.valid L.valid L.current L.key int(3)
int(4)
int(3)
OutOfBoundsException:Cannot seek to 0 which is below the offset 1
OutOfBoundsException:Cannot seek to 4 which is behind offset 1 plus count 3
bool(false)
int(2)
int(3)
int(2)
int(1)
int(2)
#7: L.valid L.current L.key [0=>1] L.next L.valid L.current L.key [1=>2] L.next L.valid L.current L.key [2=>3] L.next L.valid 
L.current int(1)
int(1)
L.next L.key L.current int(1)
int(2)

#8: L.rewind L.valid L.current L.key [0=>1] L.next L.valid L.current L.key [1=>2] L.next L.valid L.rewind L.valid L.current L.key [0=>1] L.next L.valid L.current L.key [1=>2] L.next L.valid L.rewind L.valid L.current L.key [0=>1] 
#9: L.rewind L.valid 
bool(false)
NULL
NULL
NULL
NULL
A.rewind A.valid A.current A.key 
A.valid A.valid A.valid A.valid 
#10: A.rewind A.valid A.current A.key A.valid A.current A.key [0=>1] A.valid A.next A.valid A.current A.key A.valid A.current A.key [1=>2] A.valid A.next A.valid E.rewind E.valid B.rewind B.valid B.current B.key B.valid B.current B.key [0=>3] B.valid B.next B.valid 
NULL
bool(false)
#11: A.rewind A.valid A.current A.key A.valid A.current A.key [0=>1] A.valid A.next A.valid A.current A.key A.valid A.current A.key [1=>2] 
A.valid A.current A.key int(0)
string(1) "L"
int(2)
int(1)

A.valid A.valid 
A.valid A.next A.valid E.rewind E.valid B.rewind B.valid B.current B.key B.valid B.next B.valid C.rewind C.valid C.current C.key 
C.valid C.current C.key int(9)
int(3)
int(4)
#12: L.rewind L.valid L.current L.key L.next [0=>1] L.valid L.current L.key L.next [1=>2] L.valid L.current L.key L.next [2=>3] L.valid 
L.rewind L.valid L.current L.key L.next 
L.valid bool(true)
string(1) "x"
string(1) "x"
L.valid L.current L.key L.next 
L.valid bool(false)
bool(true)
L.valid 
bool(false)
NULL
rewind Error:The object is in an invalid state as the parent constructor was not called
valid Error:The object is in an invalid state as the parent constructor was not called
current Error:The object is in an invalid state as the parent constructor was not called
key Error:The object is in an invalid state as the parent constructor was not called
next Error:The object is in an invalid state as the parent constructor was not called
getInnerIterator Error:The object is in an invalid state as the parent constructor was not called
rewind Error:The object is in an invalid state as the parent constructor was not called
valid Error:The object is in an invalid state as the parent constructor was not called
current Error:The object is in an invalid state as the parent constructor was not called
key Error:The object is in an invalid state as the parent constructor was not called
next Error:The object is in an invalid state as the parent constructor was not called
getInnerIterator Error:The object is in an invalid state as the parent constructor was not called
getIteratorIndex Error:The object is in an invalid state as the parent constructor was not called
getArrayIterator Error:The object is in an invalid state as the parent constructor was not called
BadMethodCallException:AppendIterator::getIterator() must be called exactly once per instance
BadMethodCallException:IteratorIterator::getIterator() must be called exactly once per instance
BadMethodCallException:LimitIterator::getIterator() must be called exactly once per instance
int(0)
boo
bool(false)
NULL
NULL
bool(true)
int(2)
#13: [0=>5] [1=>6] 
array(5) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "a"
  [3]=>
  string(1) "b"
  [4]=>
  string(1) "a"
}
int(3)
bool(true)
Call to undefined method IteratorIterator::nope()
int(2)
1=>2 0=>3 2=>4 P1 P3 
"##, 0);
}
