<?php
$c = function($a, $b = 0) { return "c:$a"; };
$d = function($x) { return "d:$x"; };
function sh($m) { echo get_class($m), ' ', $m->class, '::', $m->name, ' n=', $m->getNumberOfParameters(), ' req=', $m->getNumberOfRequiredParameters(), ' int=', var_export($m->isInternal(), true), ' file=', var_export($m->getFileName(), true), "\n"; }
foreach ([new ReflectionClass('closure'), new ReflectionClass($c), new ReflectionObject($c)] as $i => $rc) {
  echo "-- $i ", $rc->name, "\n";
  var_dump($rc->hasMethod('__invoke'), $rc->hasMethod('__INVOKE'));
  sh($rc->getMethod('__invoke')); sh($rc->getMethod('__INVOKE'));
  foreach ($rc->getMethods() as $m) if ($m->name == '__invoke') sh($m);
}
$m = (new ReflectionClass('Closure'))->getMethod('__invoke');
echo $m->invoke($c, 1), ' ', $m->invoke($d, 2), ' ', $m->invokeArgs($d, [3]), "\n";
try { echo $m->invoke(new stdClass, 1), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$m = new ReflectionMethod($c, '__invoke'); sh($m);
echo $m->invoke($d, 5), "\n";
$g = $m->getClosure($c); echo $g(7), ' ', $g->__invoke(8), ' ', var_export($g === $c, true), "\n";
try { $m->getClosure(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
echo $m;
echo (new ReflectionClass('Closure'))->getMethod('__invoke');
var_dump($m->getParameters()[1]->isDefaultValueAvailable(), $m->getParameters()[1]->isOptional());
try { var_dump($m->getParameters()[1]->getDefaultValue()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$p = new ReflectionParameter([$c, '__invoke'], 1); echo $p->name, ' ', var_export($p->isOptional(), true), ' ', get_class($p->getDeclaringFunction()), ' ', $p->getDeclaringFunction()->name, ' ', var_export($p->getDeclaringClass()?->name, true), "\n";
try { new ReflectionParameter([$c, '__invoke'], 'zz'); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$p = new ReflectionParameter($c, 'b'); $f = $p->getDeclaringFunction(); echo get_class($f), ' ', $f->getNumberOfParameters(), ' ', var_export($p->getDeclaringClass(), true), "\n";
$ps = (new ReflectionMethod($c, '__invoke'))->getParameters(); $f = $ps[0]->getDeclaringFunction(); echo get_class($f), ' ', $f->name, ' ', $f->class, ' ', $f->getNumberOfParameters(), "\n";
try { echo (new ReflectionMethod($c, '__invoke'))->getPrototype(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { new ReflectionMethod('Closure', '__invoke'); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
$st = static fn(int ...$r): int => 1; echo new ReflectionMethod($st, '__invoke');
