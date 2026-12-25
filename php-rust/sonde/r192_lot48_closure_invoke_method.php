<?php
$f = function (Traversable $a, int $b = 1) {};
$m = new ReflectionMethod($f, '__invoke'); var_dump($m->name, $m->class, $m->getNumberOfParameters(), $m->getParameters()[0]->getName(), (string)$m->getParameters()[0]->getType(), $m->isPublic(), $m->isStatic());
var_dump(method_exists($f, '__invoke'), (new ReflectionClass($f))->hasMethod('__invoke'), (new ReflectionObject($f))->getMethod('__invoke')->name);
try { new ReflectionMethod('Closure', '__invoke'); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
