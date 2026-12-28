<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { public $a; function m($x) {} const C = 1; }
foreach ([new ReflectionClass('P'), new ReflectionObject(new P), new ReflectionMethod('P', 'm'), new ReflectionProperty('P', 'a'), new ReflectionClassConstant('P', 'C'), new ReflectionFunction('strlen'), new ReflectionExtension('standard'), new ReflectionParameter(['P', 'm'], 0), new ReflectionException('x')] as $o) {
    t(fn() => get_class(clone $o));
    t(fn() => strlen(serialize($o)) > 0);
}
t(fn() => unserialize('O:15:"ReflectionClass":0:{}'));
t(fn() => unserialize('C:15:"ReflectionClass":0:{}'));
t(fn() => unserialize('O:18:"ReflectionProperty":0:{}'));
t(fn() => serialize([1, [new ReflectionClass('P')]]));
class RC extends ArrayObject {} t(fn() => strlen(serialize(new RC([1]))) > 0);
