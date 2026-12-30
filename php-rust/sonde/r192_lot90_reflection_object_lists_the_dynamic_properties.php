<?php
#[AllowDynamicProperties] class C { public $a = 1; protected $b; private $c; static $s; } $o = new C; $o->dyn = 1; $o->{"1"} = 2; $r = new ReflectionObject($o);
foreach ([null, 1, 4, 16, 3, 2] as $f) { echo json_encode($f), ": "; foreach ($f === null ? $r->getProperties() : $r->getProperties($f) as $p) { echo $p->class, "::", $p->name, "(", $p->isDefault() ? "d" : "dyn", ") "; } echo "\n"; }
$s = new stdClass; $s->x = 1; var_dump(count((new ReflectionObject($s))->getProperties()), count((new ReflectionClass($s))->getProperties())); unset($o->a); echo count($r->getProperties()), "\n";
foreach ((new ReflectionObject($s))->getProperties() as $p) { var_dump($p->getValue($s), $p->isPublic(), $p->getDeclaringClass()->name); }
