<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function uf($a) {}
t(fn() => (new ReflectionFunction(function() {}))->isAnonymous());
t(fn() => (new ReflectionFunction('uf'))->isAnonymous());
t(fn() => (new ReflectionFunction(uf(...)))->name);
t(fn() => new ReflectionFunction([1, 2, 3]));
t(fn() => new ReflectionFunction([]));
t(fn() => new ReflectionFunction(1));
t(fn() => new ReflectionFunction(1.5));
t(fn() => new ReflectionFunction(true));
t(fn() => new ReflectionFunction(new stdClass));
t(fn() => new ReflectionFunction());
t(fn() => new ReflectionFunction(1, 2));
t(fn() => new ReflectionFunction('nonExistentFunction'));
