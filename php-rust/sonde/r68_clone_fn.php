<?php
class K { public $a = 1; function __clone() { $this->a++; } }
$f = clone(...); echo $f(new K)->a, ' ', get_class($f), ' ', (new ReflectionFunction($f))->getName(), "\n";
var_dump(function_exists('clone'), is_callable('clone'));
echo array_map('clone', [new K, new K])[1]->a, ' ', call_user_func('clone', new K)->a, "\n";
$k = clone(object: new K, withProperties: ['a' => 3]); echo $k->a, "\n";
echo (new ReflectionFunction('clone'))->getNumberOfParameters(), "\n";
try { call_user_func('clone', 5); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
