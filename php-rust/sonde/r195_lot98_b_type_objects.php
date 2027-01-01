<?php
$r = new ReflectionMethod("DateTime", "createFromFormat");
$t = $r->getTentativeReturnType(); echo get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
foreach ($t->getTypes() as $m) echo get_class($m), " ", $m, " ", var_export($m->isBuiltin(), true), "\n";
$t = (new ReflectionMethod("Countable", "count"))->getTentativeReturnType(); echo get_class($t), " ", $t->getName(), " ", var_export($t->isBuiltin(), true), "\n";
$p = (new ReflectionMethod("DateTime", "createFromFormat"))->getParameters()[2]; $t = $p->getType(); echo get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), " ", var_export($t->isBuiltin(), true), "\n";
