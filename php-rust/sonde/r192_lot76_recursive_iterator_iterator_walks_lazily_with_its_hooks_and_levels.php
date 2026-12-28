<?php
class RA extends RecursiveArrayIterator {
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
