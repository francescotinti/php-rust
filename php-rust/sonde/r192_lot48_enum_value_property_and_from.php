<?php
enum U { case A; } enum B: string { case A = 'a'; }
$p = new ReflectionProperty('B', 'value'); var_dump($p->getModifiers(), $p->isReadOnly(), $p->isPublic(), $p->hasDefaultValue(), $p->getValue(B::A), $p->isStatic(), $p->getDeclaringClass()->name, $p->hasType());
$m = new ReflectionMethod('B', 'from'); var_dump($m->getModifiers(), $m->isInternal(), $m->getFileName(), (string)$m->getParameters()[0]->getType(), $m->getParameters()[0]->name, (string)$m->getReturnType(), $m->class, $m->getDocComment());
$c = new ReflectionMethod('U', 'cases'); var_dump((string)$c->getReturnType(), $c->getModifiers()); try { new ReflectionMethod('U', 'from'); } catch (ReflectionException $e) { echo $e->getMessage(); }
