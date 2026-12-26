<?php
class G {} class H extends G { public static ?G $a = null; public static int $b = 1; public static int $c; public static ?int $d; public static $e; protected static self|int $f = 1; public static array $g = []; }
foreach (['a','b','c','d','e','f','g'] as $p) { $r = new ReflectionProperty('H', $p); $t = $r->getType(); echo $p, '=', $t === null ? 'NULL' : $t, ' ', var_export($r->hasType(), true), ' ', var_export($r->hasDefaultValue(), true), ' ', var_export($r->isInitialized(), true), ' ', $t ? var_export($t->allowsNull(), true) . get_class($t) : '', "\n"; }
echo new ReflectionProperty('H', 'b'), new ReflectionProperty('H', 'c'), new ReflectionProperty('H', 'a');
H::$c = 4; var_dump((new ReflectionProperty('H', 'c'))->isInitialized(), (new ReflectionClass('H'))->getStaticProperties(), (new ReflectionClass('H'))->getDefaultProperties());
try { var_dump((new ReflectionProperty('H', 'd'))->getValue()); } catch (Error $e) { echo $e->getMessage(), "\n"; }
class Par { public static int $inh = 3; protected static ?Par $inst; public static $un; } class Chi extends Par { public static string $own = "o"; }
foreach ([['Chi','inh'],['Chi','inst'],['Chi','own'],['Chi','un'],['Par','inst']] as [$c, $p]) { $r = new ReflectionProperty($c, $p); echo $c, '::', $p, ' ', $r->getType() ?? 'NULL', ' ', var_export($r->isInitialized(), true), ' ', $r->getDeclaringClass()->name, "\n"; }
var_dump((new ReflectionClass('Chi'))->getStaticProperties()); echo new ReflectionClass('Chi');
trait TS { public static int $ts = 1; public static ?array $tu; } class UT { use TS; } $r = new ReflectionProperty('UT', 'ts'); echo $r->getType(), ' ', (new ReflectionProperty('UT', 'tu'))->getType(), ' ', var_export((new ReflectionProperty('UT', 'tu'))->isInitialized(), true), "\n";
(new ReflectionProperty('H', 'd'))->setValue(null, 9); var_dump((new ReflectionProperty('H', 'd'))->isInitialized(), H::$d);

