<?php
foreach ([["ArrayObject", "count"], ["Countable", "count"], ["DateTime", "format"], ["Exception", "getMessage"]] as [$c, $m]) { $r = new ReflectionMethod($c, $m); echo "$c::$m ", var_export($r->getExtensionName(), true), " ", $r->getExtension() ? $r->getExtension()->getName() : "-", "\n"; }
class U { function f() {} }
$r = new ReflectionMethod("U", "f"); var_dump($r->getExtensionName(), $r->getExtension());
$r = new ReflectionClass("U"); var_dump($r->getExtensionName(), $r->getExtension());
