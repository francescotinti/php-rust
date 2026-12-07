<?php
function t($l, $f) { echo "#$l "; try { $r = $f(); echo is_object($r) && !($r instanceof JsonSerializable) ? get_class($r) : json_encode($r), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), ' @', $e->getLine(), "\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });

class S { private $h = 'hid'; private function pm($a = 1) { return "pm$a:" . $this->h; } protected static function ps($x) { return "ps$x:" . static::class; } public function &ref() { return $this->h; } function gen() { yield 1; yield 2; }
  function byref(&$v, ...$r) { $v = count($r); return $v; } function __invoke($a) { return "inv$a"; } public function over() { return 'S::over'; } function __construct(public $c = 'ctor') {} }
class S2 extends S { public function over() { return 'S2::over'; } }
abstract class AA { abstract function ab(); static function sa() { return 'sa:' . static::class; } } class A2 extends AA { function ab() { return 'ab'; } }
trait TR { private function tp() { return 'tp:' . self::class; } } class UR { use TR { tp as public pub; } }
enum E2 { case X; function nm() { return $this->name; } static function mk() { return self::X; } }
function inv($o, $m, ...$a) { $r = new ReflectionMethod($o, $m); $r->setAccessible(true); return $r->invoke(is_object($o) && !$r->isStatic() ? $o : null, ...$a); }

t(1, fn() => (new ReflectionMethod('S', 'pm'))->getClosure(new S)(5));
t(2, fn() => (new ReflectionMethod('S', 'pm'))->getClosure(new S2)());
t(3, fn() => (new ReflectionMethod('S2', 'over'))->getClosure(new S2)());
t(4, fn() => (new ReflectionMethod('S', 'over'))->getClosure(new S2)());
t(5, fn() => (new ReflectionMethod('S2', 'over'))->getClosure(new S));
t(6, fn() => (new ReflectionMethod('S', 'ps'))->getClosure()(1));
t(7, fn() => (new ReflectionMethod('S2', 'ps'))->getClosure(null)(2));
t(8, fn() => (new ReflectionMethod('S', 'pm'))->getClosure());
t(9, fn() => (new ReflectionMethod('S', 'pm'))->getClosure(new stdClass));
t(10, fn() => (new ReflectionClass('S2'))->getMethod('pm')->getClosure(new S2)(3));
t(11, fn() => (new ReflectionObject(new S2))->getMethod('over')->getClosure(new S2)());
t(12, fn() => ReflectionMethod::createFromMethodName('S::pm')->getClosure(new S)(4));
t(13, fn() => (new ReflectionMethod('\\S', 'over'))->getClosure(new S)());
t(14, fn() => (new ReflectionMethod('s', 'OVER'))->getClosure(new S)());
t(15, fn() => (new ReflectionMethod(new S2, 'over'))->getClosure(new S2)());
t(16, fn() => iterator_to_array((new ReflectionMethod('S', 'gen'))->getClosure(new S)()));
t(17, function () { $v = 0; $c = (new ReflectionMethod('S', 'byref'))->getClosure(new S); $c($v, 1, 2, 3); return $v; });
t(18, fn() => (new ReflectionMethod('S', '__invoke'))->getClosure(new S)('Z'));
t(19, fn() => (new ReflectionMethod('S', '__construct'))->getClosure(new S) instanceof Closure);
t(20, fn() => (new ReflectionMethod('AA', 'sa'))->getClosure()());
t(21, fn() => (new ReflectionMethod('A2', 'sa'))->getClosure()());
t(22, fn() => (new ReflectionMethod('A2', 'ab'))->getClosure(new A2)());
t(23, fn() => (new ReflectionMethod('UR', 'pub'))->getClosure(new UR)());
t(24, fn() => (new ReflectionMethod('UR', 'tp'))->getClosure(new UR)());
t(25, fn() => (new ReflectionMethod('E2', 'nm'))->getClosure(E2::X)());
t(26, fn() => (new ReflectionMethod('E2', 'mk'))->getClosure()()->name);
t(27, fn() => inv(new S, 'pm', 9));
t(28, fn() => inv(new S2, 'pm'));
t(29, fn() => inv('S', 'ps', 7));
t(30, fn() => inv(new S2, 'over'));
t(31, fn() => (new ReflectionMethod('S', 'pm'))->invokeArgs(new S, [8]));
t(32, fn() => array_map((new ReflectionMethod('S', 'pm'))->getClosure(new S), [1, 2]));
t(33, fn() => call_user_func_array((new ReflectionMethod('S', 'pm'))->getClosure(new S), ['a' => 'N']));
t(34, fn() => (new ReflectionFunction('strlen'))->getClosure()('abc'));
t(35, fn() => (new ReflectionFunction(fn($a) => $a * 2))->getClosure()(4));
t(36, fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new ArrayObject([1, 2]))());
t(37, fn() => (new ReflectionMethod('S', 'pm'))->getClosure(new S)->bindTo(new S2)());
t(38, fn() => (new ReflectionMethod('S', 'pm'))->getClosure(new S)->bindTo(new stdClass));
t(39, fn() => (new ReflectionClass('S'))->getConstructor()->getNumberOfParameters());
t(40, fn() => (new ReflectionMethod('S', 'nope'))->getClosure(new S));
