<?php
enum U { case A; } enum B: int { case A = 1; function own() {} }
foreach (['U', 'B'] as $e) { $r = new ReflectionClass($e); var_dump(array_map(fn($m) => $m->name, $r->getMethods()), array_map(fn($p) => $p->name . ':' . $p->getType() . ':' . ($p->isReadOnly() ? 'ro' : 'rw') . ':' . $p->class, $r->getProperties()), $r->hasMethod('cases'), $r->hasProperty('name'), $r->hasProperty('value')); }
var_dump((new ReflectionClass('B'))->getMethod('tryFrom')->name, (new ReflectionMethod('B', 'TRYFROM'))->name, (string)(new ReflectionProperty('B', 'value'))->getType(), (new ReflectionMethod('B', 'from'))->isStatic(), (new ReflectionMethod('U', 'cases'))->getNumberOfParameters(), (string)(new ReflectionMethod('B', 'tryFrom'))->getReturnType(), (new ReflectionMethod('B','from'))->isInternal());
var_dump((new ReflectionProperty('U', 'name'))->getValue(U::A));
