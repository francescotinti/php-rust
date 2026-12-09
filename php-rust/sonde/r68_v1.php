<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }

class K { public $a = 1; public $o; function __construct() { $this->o = new stdClass; } function __clone() { $this->a++; } }
final class RK { function __construct(public readonly int $x = 1, public readonly array $l = []) {} }
enum Su { case A; #[\Deprecated] case B; #[\Deprecated('use A', since: '2.0')] case C; const D = self::B; }
t(1, function(){ $f = clone(...); $k = $f(new K); return [$k->a, get_class($f), (new ReflectionFunction($f))->getName()]; });
t(2, function(){ return [function_exists('clone'), is_callable('clone'), array_map('clone', [new K, new K])[1]->a]; });
t(3, function(){ $k = clone(new K, ['a' => 9]); return $k->a; });
t(4, function(){ $r = clone(new RK(1, [1]), ['x' => 5]); return [$r->x, $r->l]; });
t(5, function(){ $r = new RK(1); $r2 = clone($r, ['nope' => 1]); return get_object_vars($r2); });
t(6, function(){ return clone(new RK, ['x' => 'str']); });
t(7, function(){ return call_user_func('clone', new K)->a; });
t(8, function(){ return clone(5); });
t(9, function(){ return [Su::A->name, Su::B->name]; });
t(10, function(){ return Su::C->name; });
t(11, function(){ return [Su::D->name, count(Su::cases()), constant('Su::B')->name]; });
t(13, function(){ return [ini_get('max_memory_limit'), ini_get('memory_limit'), ini_set('memory_limit', '256M'), ini_get('memory_limit')]; });
t(18, function(){ $k = new K; $c = clone($k, []); return [$c->a, $c->o === $k->o]; });
t(19, function(){ return (new ReflectionFunction('clone'))->getNumberOfParameters(); });
t(20, function(){ $k = clone(object: new K, withProperties: ['a' => 3]); return $k->a; });
t(21, function(){ return array_map(clone(...), [new K])[0]->a; });
t(22, function(){ class Pv { private $p = 1; protected $q = 2; function g() { return [$this->p, $this->q]; } } return (clone(new Pv, ['p' => 7]))->g(); });
t(23, function(){ class Pw { private $p = 1; function w() { return clone($this, ['p' => 7]); } function g() { return $this->p; } } return (new Pw)->w()->g(); });
t(24, function(){ class Hk { public int $v = 1 { set => $value * 2; } } return (clone(new Hk, ['v' => 5]))->v; });
t(25, function(){ return clone(new stdClass, ['dyn' => 1, 5 => 2]); });
