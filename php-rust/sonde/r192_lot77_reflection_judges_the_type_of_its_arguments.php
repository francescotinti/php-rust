<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

t(fn() => new ReflectionClass([]));
t(fn() => (new ReflectionClass(null))->getName());
t(fn() => (new ReflectionClass('stdClass'))->getMethod([]));
t(fn() => (new ReflectionClass('stdClass'))->getProperty(new stdClass));
t(fn() => (new ReflectionClass('stdClass'))->newInstanceArgs('x'));
t(fn() => (new ReflectionClass('stdClass'))->isSubclassOf([]));
class S { static $p = 1; }
t(fn() => (new ReflectionClass('S'))->getStaticPropertyValue([]));
t(fn() => (new ReflectionClass('S'))->setStaticPropertyValue([], 1));
t(fn() => new ReflectionExtension([]));
t(fn() => new ReflectionConstant([]));
t(fn() => new ReflectionClassConstant([], 'A'));
t(fn() => new ReflectionEnum([]));
