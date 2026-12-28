<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => new ReflectionClass());
t(fn() => (new ReflectionClass('stdClass'))->getMethod());
t(fn() => (new ReflectionObject(new stdClass))->isSubclassOf());
t(fn() => new ReflectionMethod());
t(fn() => new ReflectionProperty());
t(fn() => new ReflectionExtension());
t(fn() => new RecursiveIteratorIterator());
t(fn() => new RecursiveTreeIterator());
t(fn() => new LimitIterator());
t(fn() => (new ArrayObject([]))->offsetGet());
t(fn() => new CachingIterator());
t(fn() => (new SplFixedArray(2))->offsetSet(1));
t(fn() => (new DateTime)->setDate(1));
class U extends ArrayObject { function __construct($a, $b) {} }
t(fn() => new U(1));
function uf($a) {} t(fn() => uf());
