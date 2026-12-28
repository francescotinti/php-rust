<?php
class L implements Iterator { private $i = 0; function __construct(private $a, private $n = 'L') {}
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
