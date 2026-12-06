<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function gc($cls, $m, $o = null, ...$a) { $c = (new ReflectionMethod($cls, $m))->getClosure($o); if (!$c instanceof Closure) return ['NOT-CLOSURE', $c]; $r = $c(...$a); return is_object($r) ? get_class($r) : $r; }
$i = 0;
$anon = new class { function m() { return 'anon.m'; } static function s() { return 'anon.s'; } private function p() { return 'anon.p'; } };
t(++$i . '[anon m]', fn() => gc($anon, 'm', $anon));
t(++$i . '[anon s]', fn() => gc($anon, 's'));
t(++$i . '[anon p by name]', fn() => gc(get_class($anon), 'p', $anon));
class Real { function m() { return 'real.m'; } static function s() { return 'real.s/' . static::class; } }
class_alias('Real', 'Ali');
t(++$i . '[alias m]', fn() => gc('Ali', 'm', new Real));
t(++$i . '[alias s]', fn() => gc('ali', 's'));
spl_autoload_register(function ($c) { if ($c === 'Lazy') { eval('class Lazy extends Real { function lm() { return "lazy.lm"; } }'); } });
t(++$i . '[autoload lm]', fn() => gc('Lazy', 'lm', new Lazy));
t(++$i . '[autoload s]', fn() => gc('Lazy', 's'));
$cases = [
 ['ArrayObject', 'count', fn() => new ArrayObject([1, 2]), []], ['ArrayObject', 'offsetGet', fn() => new ArrayObject([5, 6]), [1]], ['ArrayObject', 'getArrayCopy', fn() => new ArrayObject([5]), []],
 ['ArrayIterator', 'current', fn() => new ArrayIterator([7]), []], ['SplStack', 'push', fn() => new SplStack, [1]], ['SplDoublyLinkedList', 'count', fn() => new SplStack, []], ['SplObjectStorage', 'count', fn() => new SplObjectStorage, []],
 ['SplFixedArray', 'getSize', fn() => new SplFixedArray(3), []], ['SplQueue', 'isEmpty', fn() => new SplQueue, []], ['SplPriorityQueue', 'count', fn() => new SplPriorityQueue, []], ['SplMinHeap', 'isEmpty', fn() => new SplMinHeap, []],
 ['Exception', 'getMessage', fn() => new Exception('em'), []], ['Exception', 'getCode', fn() => new RuntimeException('x', 5), []], ['RuntimeException', 'getMessage', fn() => new RuntimeException('rm'), []], ['Error', 'getMessage', fn() => new TypeError('te'), []],
 ['DateTime', 'format', fn() => new DateTime('2020-01-02 UTC'), ['Y-m-d']], ['DateTimeImmutable', 'format', fn() => new DateTimeImmutable('2021-03-04 UTC'), ['Y']], ['DateTime', 'createFromFormat', null, ['Y-m-d H:i:s', '2020-05-06 00:00:00']], ['DateInterval', 'format', fn() => new DateInterval('P1D'), ['%d']], ['DateTimeZone', 'getName', fn() => new DateTimeZone('UTC'), []],
 ['Closure', 'bindTo', fn() => function () {}, [null]], ['Closure', 'call', fn() => function () { return 'called'; }, [new stdClass]], ['Closure', 'fromCallable', null, ['strlen']], ['Closure', 'bind', null, [function () {}, null]], ['Closure', '__invoke', fn() => fn() => 'inv', []],
 ['Generator', 'current', fn() => (function () { yield 9; })(), []], ['Generator', 'send', fn() => (function () { $x = yield 1; yield $x; })(), ['s']],
 ['WeakMap', 'count', fn() => new WeakMap, []], ['WeakReference', 'create', null, [new stdClass]], ['WeakReference', 'get', fn() => WeakReference::create($GLOBALS['anon']), []], ['stdClass', 'nope', fn() => new stdClass, []],
 ['ReflectionClass', 'getName', fn() => new ReflectionClass('Real'), []], ['ReflectionMethod', 'getName', fn() => new ReflectionMethod('Real', 'm'), []], ['ReflectionFunction', 'getName', fn() => new ReflectionFunction('strlen'), []], ['ReflectionMethod', 'createFromMethodName', null, ['Real::m']], ['ReflectionNamedType', 'getName', fn() => (new ReflectionFunction(fn(int $a) => 1))->getParameters()[0]->getType(), []],

 ['SplFileInfo', 'getFilename', fn() => new SplFileInfo('/tmp/abc.txt'), []], ['ArrayObject', '__construct', fn() => new ArrayObject, [[1, 2, 3]]], ['Exception', '__construct', fn() => new Exception('a'), ['b']], ['Exception', '__toString', fn() => new Exception('zz'), []], ['Exception', 'getTraceAsString', fn() => new Exception('zz'), []], ['Exception', 'getPrevious', fn() => new Exception('zz'), []],
 ['IteratorIterator', 'current', fn() => new IteratorIterator(new ArrayIterator([4])), []], ['CachingIterator', 'hasNext', fn() => new CachingIterator(new ArrayIterator([4])), []], ['Fiber', 'isStarted', fn() => new Fiber(fn() => 1), []], ['SplTempFileObject', 'eof', fn() => new SplTempFileObject, []], ['SplObjectStorage', 'attach', fn() => new SplObjectStorage, [new stdClass]],
];
foreach ($cases as [$cls, $m, $mk, $a]) {
  t(++$i . "[$cls::$m exists]", fn() => method_exists($cls, $m));
  t(++$i . "[$cls::$m]", fn() => gc($cls, $m, $mk ? $mk() : null, ...$a));
  t(++$i . "[\\$cls::$m lc]", fn() => gc(strtolower($cls), $m, $mk ? $mk() : null, ...$a));
  if ($mk) t(++$i . "[obj $cls::$m]", function () use ($mk, $m, $a) { $o = $mk(); return gc($o, $m, $o, ...$a); });
}
class MyAO extends ArrayObject { function count(): int { return 99; } } class MyEx extends Exception { } class MyDT extends DateTime { function format($f): string { return 'my'; } }
t(++$i . '[ArrayObject::count on MyAO]', fn() => gc('ArrayObject', 'count', new MyAO([1])));
t(++$i . '[MyAO::count]', fn() => gc('MyAO', 'count', new MyAO([1])));
t(++$i . '[MyAO::offsetGet inherited]', fn() => gc('MyAO', 'offsetGet', new MyAO([4]), 0));
t(++$i . '[MyEx::getMessage]', fn() => gc('MyEx', 'getMessage', new MyEx('mine')));
t(++$i . '[Exception::getMessage on MyEx]', fn() => gc('Exception', 'getMessage', new MyEx('mine2')));
t(++$i . '[MyEx::getLine]', fn() => gc('MyEx', 'getLine', new MyEx('l')) > 0);
t(++$i . '[DateTime::format on MyDT]', fn() => gc('DateTime', 'format', new MyDT('2020-01-01 UTC'), 'Y'));
t(++$i . '[MyDT::getTimestamp]', fn() => gc('MyDT', 'getTimestamp', new MyDT('2020-01-01 UTC')));
t(++$i . '[MyDT::modify]', fn() => gc('MyDT', 'modify', new MyDT('2020-01-01 UTC'), '+1 day'));
