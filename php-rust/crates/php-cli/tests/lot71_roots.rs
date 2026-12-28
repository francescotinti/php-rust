//! S-195, lot 71: the SPL classes that were missing (iterators, heaps, MultipleIterator); ArrayIterator seeks; IteratorIterator is an OuterIterator.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn limit_norewind_infinite_parent_and_recursive_callback_iterators_exist() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); function g() { yield 'a' => 1; yield 'b' => 2; yield 'c' => 3; yield 'd' => 4; } t(fn() => iterator_to_array(new LimitIterator($ai(), 1, 3))); t(fn() => iterator_to_array(new LimitIterator($ai(), 2))); t(fn() => iterator_to_array(new LimitIterator($ai(), 0, 0))); t(fn() => iterator_to_array(new LimitIterator(g(), 1, 2))); t(fn() => new LimitIterator($ai(), -1)); t(fn() => new LimitIterator($ai(), 0, -2)); $l = new LimitIterator($ai(), 1, 3); $l->rewind(); t(fn() => [$l->getPosition(), $l->current(), $l->key(), $l->seek(3), $l->current(), $l->valid()]); t(fn() => $l->seek(0)); t(fn() => $l->seek(4)); $n = new NoRewindIterator($ai()); $out = []; foreach ($n as $v) { $out[] = $v; if ($v == 20) break; } foreach ($n as $v) { $out[] = $v; } t(fn() => $out); $out = []; foreach (new LimitIterator(new InfiniteIterator(new ArrayIterator([1, 2, 3])), 0, 8) as $k => $v) { $out[] = "$k:$v"; } t(fn() => $out); $tree = [1, [2, 3, [4]], 5, [6]]; t(fn() => iterator_to_array(new RecursiveIteratorIterator(new ParentIterator(new RecursiveArrayIterator($tree)), RecursiveIteratorIterator::SELF_FIRST), false)); t(fn() => iterator_to_array(new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(new RecursiveArrayIterator($tree), fn($c, $k, $it) => $it->hasChildren() || $c % 2 == 0)), false));"##, r##"{"1":20,"2":30,"3":40}
{"2":30,"3":40,"4":50}
OutOfBoundsException: Cannot seek to 0 which is behind offset 0 plus count 0
{"b":2,"c":3}
ValueError: LimitIterator::__construct(): Argument #2 ($offset) must be greater than or equal to 0
ValueError: LimitIterator::__construct(): Argument #3 ($limit) must be greater than or equal to -1
[1,20,1,3,40,true]
OutOfBoundsException: Cannot seek to 0 which is below the offset 1
OutOfBoundsException: Cannot seek to 4 which is behind offset 1 plus count 3
[10,20,20,30,40,50]
["0:1","1:2","2:3","0:1","1:2","2:3","0:1","1:2"]
[[2,3,[4]],[4],[6]]
[2,4,6]"##, 0);
}

#[test]
fn caching_iterators_look_one_element_ahead() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); $c = new CachingIterator(new ArrayIterator(['x' => 'A', 'y' => 'B', 'z' => 'C'])); $out = []; foreach ($c as $k => $v) { $out[] = $k . $v . ($c->hasNext() ? ',' : '.') . $c; } t(fn() => $out); t(fn() => $c->getFlags()); t(fn() => $c[0]); t(fn() => count($c)); $c = new CachingIterator(new ArrayIterator(['x' => 'A', 'y' => 'B']), CachingIterator::FULL_CACHE); t(fn() => (string) $c); foreach ($c as $v) {} t(fn() => [$c->getCache(), count($c), isset($c['x']), isset($c['q']), $c['y']]); $c['n'] = 5; unset($c['x']); t(fn() => $c->getCache()); t(fn() => new CachingIterator($ai(), 3)); $c = new CachingIterator($ai(), CachingIterator::TOSTRING_USE_KEY); $c->rewind(); $c->next(); t(fn() => [(string) $c, $c->current(), $c->key(), $c->valid(), $c->hasNext()]); $c = new CachingIterator($ai()); t(fn() => $c->setFlags(0)); $rc = new RecursiveCachingIterator(new RecursiveArrayIterator([1, [2, 3], 4]), 0); $out = []; foreach ($rc as $k => $v) { $out[] = [$k, $rc->hasChildren(), $rc->hasNext(), $rc->hasChildren() ? iterator_to_array($rc->getChildren()) : null]; } t(fn() => $out);"##, r##"["xA,A","yB,B","zC.C"]
1
BadMethodCallException: CachingIterator does not use a full cache (see CachingIterator::__construct)
BadMethodCallException: CachingIterator does not use a full cache (see CachingIterator::__construct)
BadMethodCallException: CachingIterator does not fetch string value (see CachingIterator::__construct)
[{"x":"A","y":"B"},2,true,false,"B"]
{"y":"B","n":5}
ValueError: CachingIterator::__construct(): Argument #2 ($flags) must contain only one of CachingIterator::CALL_TOSTRING, CachingIterator::TOSTRING_USE_KEY, CachingIterator::TOSTRING_USE_CURRENT, or CachingIterator::TOSTRING_USE_INNER
["1",20,1,true,true]
InvalidArgumentException: Unsetting flag CALL_TO_STRING is not possible
[[0,false,true,null],[1,true,true,[2,3]],[2,false,false,null]]"##, 0);
}

#[test]
fn the_spl_heaps_exist_and_leave_in_zends_order() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); $h = new SplMinHeap; foreach ([5, 1, 8, 3, 9, 2, 1] as $v) { $h->insert($v); } t(fn() => [count($h), $h->top(), $h->key(), $h->isEmpty(), $h->valid()]); $out = []; foreach ($h as $k => $v) { $out[] = "$k:$v"; } t(fn() => $out); t(fn() => [count($h), $h->isEmpty(), $h->current(), $h->key(), $h->valid()]); t(fn() => $h->extract()); t(fn() => $h->top()); $h = new SplMaxHeap; foreach ([[1, 'a'], [3, 'b'], [1, 'c'], [2, 'd'], [3, 'e']] as $v) { $h->insert($v); } $out = []; while (!$h->isEmpty()) { $out[] = $h->extract(); } t(fn() => $out); class MyH extends SplHeap { public $thr = false; protected function compare($a, $b): int { if ($this->thr) throw new Exception('cmp'); return strlen($a) <=> strlen($b); } } $h = new MyH; foreach (['ccc', 'a', 'bb', 'dddd', 'ee'] as $v) { $h->insert($v); } t(fn() => $h->top()); $h->thr = true; t(fn() => $h->insert('zzzzz')); t(fn() => [$h->isCorrupted(), count($h)]); t(fn() => $h->top()); t(fn() => $h->extract()); t(fn() => $h->recoverFromCorruption()); $h->thr = false; t(fn() => [$h->isCorrupted(), $h->extract(), count($h)]); $h = new SplMinHeap; $h->insert(3); $h->insert(1); var_dump($h); t(fn() => new SplHeap);"##, r##"[7,1,6,false,true]
["6:1","5:1","4:2","3:3","2:5","1:8","0:9"]
[0,true,null,-1,false]
RuntimeException: Can't extract from an empty heap
RuntimeException: Can't peek at an empty heap
[[3,"e"],[3,"b"],[2,"d"],[1,"c"],[1,"a"]]
'dddd'
Exception: cmp
[true,6]
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
true
[false,"dddd",5]
object(SplMinHeap)#4 (3) {
  ["flags":"SplHeap":private]=>
  int(0)
  ["isCorrupted":"SplHeap":private]=>
  bool(false)
  ["heap":"SplHeap":private]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(3)
  }
}
Error: Cannot instantiate abstract class SplHeap"##, 0);
}

#[test]
fn multipleiterator_steps_several_iterators_together() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); $m = new MultipleIterator(); t(fn() => [$m->getFlags(), $m->valid(), $m->countIterators()]); t(fn() => $m->current()); $a1 = new ArrayIterator([1, 2, 3]); $a2 = new ArrayIterator(['x' => 'a', 'y' => 'b']); $m->attachIterator($a1); $m->attachIterator($a2); $out = []; foreach ($m as $k => $v) { $out[] = [$k, $v]; } t(fn() => $out); t(fn() => $m->current()); $m = new MultipleIterator(MultipleIterator::MIT_NEED_ANY | MultipleIterator::MIT_KEYS_ASSOC); $m->attachIterator($a1, 'one'); $m->attachIterator($a2, 'two'); t(fn() => $m->attachIterator(new ArrayIterator([]), 'one')); $out = []; foreach ($m as $k => $v) { $out[] = [$k, $v]; } t(fn() => $out); t(fn() => [$m->containsIterator($a1), $m->countIterators()]); $m->detachIterator($a1); t(fn() => [$m->containsIterator($a1), $m->countIterators()]);"##, r##"[1,false,0]
RuntimeException: Called current() on an invalid iterator
[[[0,"x"],[1,"a"]],[[1,"y"],[2,"b"]]]
RuntimeException: Called current() with non valid sub iterator
InvalidArgumentException: Key duplication error
[[{"one":0,"two":"x"},{"one":1,"two":"a"}],[{"one":1,"two":"y"},{"one":2,"two":"b"}],[{"one":2,"two":null},{"one":3,"two":null}]]
[true,2]
[false,1]"##, 0);
}

#[test]
fn arrayiterator_seeks() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); $a = $ai(); t(fn() => $a instanceof SeekableIterator); $a->seek(3); t(fn() => [$a->current(), $a->key()]); t(fn() => $a->seek(5)); t(fn() => $a->seek(-1)); t(fn() => iterator_to_array(new LimitIterator($ai(), 9, 3))); t(fn() => in_array('SeekableIterator', class_implements('ArrayIterator')));"##, r##"true
[40,3]
OutOfBoundsException: Seek position 5 is out of range
OutOfBoundsException: Seek position -1 is out of range
OutOfBoundsException: Seek position 9 is out of range
true"##, 0);
}

#[test]
fn iteratoriterator_is_an_outeriterator() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $ai = fn() => new ArrayIterator([10, 20, 30, 40, 50]); $i = new IteratorIterator($ai()); t(fn() => [$i instanceof OuterIterator, $i->getInnerIterator() instanceof ArrayIterator, in_array('OuterIterator', class_implements('IteratorIterator')), new LimitIterator($ai()) instanceof OuterIterator]); function f(OuterIterator $o) { return get_class($o); } t(fn() => f(new NoRewindIterator($ai()))); t(fn() => f($i));"##, r##"[true,true,true,true]
'NoRewindIterator'
'IteratorIterator'"##, 0);
}
