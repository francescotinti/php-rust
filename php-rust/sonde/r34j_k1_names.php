<?php
namespace N { class Closure { private $x = 'ncl'; } class ArrayObject { private $x = 'nao'; } class Sub extends \ArrayObject { private $x = 'nsub'; } enum E { case A; const X = 'ex'; } }
namespace { set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class U { private $x = 'ux'; }
class_alias('ArrayObject', 'AoAlias'); class_alias('U', 'UAlias'); class_alias('N\\Closure', 'NClAlias');
spl_autoload_register(function ($c) { echo "(al:$c)"; if ($c === 'Lazy') { eval('class Lazy { private $x = "lazy"; static function mk() { return fn() => static::class; } }'); } if ($c === 'LazyAO') { eval('class LazyAO extends ArrayObject { private $x = "lazyao"; }'); } });
$f = function () { return ($this->x ?? 'nox') . '/' . get_class(); };
$s = static function () { return get_class() . '/' . static::class; };
$i = 0;
foreach (['N\\Closure', '\\N\\Closure', 'n\\closure', 'N\\ArrayObject', 'N\\Sub', 'N\\E', 'AoAlias', 'aoalias', 'UAlias', 'NClAlias', 'Lazy', 'LazyAO', 'Lazy2', '\\Closure', '\\ArrayObject', 'CLOSURE', 'ARRAYOBJECT', 'ArrayIterator', 'SplStack', 'SplObjectStorage', 'DateTime', 'DateTimeImmutable', 'Error', 'TypeError', 'ErrorException', 'WeakMap', 'WeakReference', 'ReflectionClass', 'ReflectionFunction', 'ReflectionMethod', 'SplFixedArray', 'ArrayAccess', 'Traversable', 'JsonSerializable', 'BackedEnum', 'Fiber', 'SplSubject', 'SplQueue', 'SplPriorityQueue', 'IteratorIterator', 'CallbackFilterIterator', 'LimitIterator', 'RuntimeException', 'InvalidArgumentException', 'LogicException', 'JsonException', 'ValueError', 'ArithmeticError', 'DivisionByZeroError', 'UnhandledMatchError', 'Stringable', 'DateInterval', 'DateTimeZone', 'DatePeriod', 'SplDoublyLinkedList', 'SplHeap', 'SplMinHeap', 'SplTempFileObject', 'SplFileInfo', 'DirectoryIterator', 'RecursiveArrayIterator', 'RecursiveIteratorIterator', 'Countable', 'Attribute', 'ReturnTypeWillChange', 'AllowDynamicProperties', 'SensitiveParameter', 'Deprecated', 'Override', 'NoDiscard', 'InternalIterator', 'php_user_filter', 'Directory', '__PHP_Incomplete_Class', 'AssertionError', 'ReflectionException', 'ReflectionProperty', 'ReflectionNamedType', 'ReflectionObject', 'ReflectionEnum', 'Random\\Randomizer', 'NumberFormatter', 'PDO', 'mysqli', 'SimpleXMLElement', 'DOMDocument', 'stdclass', 'StdClass'] as $sc) {
  t(++$i . "[f.bindTo(null,$sc)]", fn() => cc($f->bindTo(null, $sc)));
  t(++$i . "[s.bindTo(null,$sc)()]", function () use ($s, $sc) { $g = $s->bindTo(null, $sc); return $g ? $g() : 'refused'; });
  t(++$i . "[f.bindTo(U,$sc)()]", function () use ($f, $sc) { $g = $f->bindTo(new U, $sc); return $g ? $g() : 'refused'; });
}
t(++$i . '[obj N Closure]', fn() => $f->bindTo(new N\Closure, N\Closure::class)());
t(++$i . '[obj N Closure scope obj]', fn() => $f->bindTo(new N\Closure, new N\Closure)());
t(++$i . '[call N Closure]', fn() => $f->call(new N\Closure));
t(++$i . '[call N Sub]', fn() => $f->call(new N\Sub));
t(++$i . '[call N AO]', fn() => $f->call(new N\ArrayObject));
t(++$i . '[enum scope obj]', fn() => (fn() => self::X)->bindTo(null, N\E::A)());
t(++$i . '[enum call]', fn() => (fn() => self::X . $this->name)->call(N\E::A));
t(++$i . '[Lazy::mk]', fn() => cc(Lazy::mk()->bindTo(null, 'Lazy')));
}
