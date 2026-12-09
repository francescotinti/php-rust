<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }

class K { public $a = 1; function __clone() { $this->a++; } }
enum Su: int { case A = 1; #[\Deprecated] case B = 2; #[\Deprecated(since: '1.2')] case C = 3;
  static function pick() { return self::B; } function me() { return static::C; } const ALIAS = self::C; }
t(1, function(){ return in_array('clone', get_defined_functions()['internal']) ? 'int' : (in_array('clone', get_defined_functions()['user']) ? 'user' : 'none'); });
t(2, function(){ $r = new ReflectionFunction('clone'); return [$r->isInternal(), $r->getName(), array_map(fn($p) => $p->getName(), $r->getParameters())]; });
t(3, function(){ return call_user_func('clone', 5); });
t(4, function(){ return call_user_func_array('clone', ['object' => new K, 'withProperties' => ['a' => 5]])->a; });
t(5, function(){ $f = 'clone'; return $f(new K)->a; });
t(6, function(){ return \clone(new K)->a ?? 0; });
t(8, function(){ return Su::A->me()->value; });
t(9, function(){ return Su::from(2)->name . Su::tryFrom(3)->name; });
t(10, function(){ $x = Su::A; return match ($x) { Su::A => 'a', Su::B => 'b' }; });
t(12, function(){ $n = 'B'; return [constant("Su::$n")->name, Su::{$n}->name, defined('Su::B')]; });
t(13, function(){ return [Su::B === Su::B, Su::B instanceof Su]; });
t(14, function(){ $c = 'Su'; return $c::B->value; });
t(15, function(){ return array_map(fn($c) => $c->name, Su::cases()); });
t(16, function(){ function dflt($x = Su::B) { return $x->name; } return [dflt(), dflt()]; });
t(17, function(){ return ini_get_all()['max_memory_limit'] ?? 'none'; });
t(18, function(){ return [ini_set('max_memory_limit', '1G'), ini_get('max_memory_limit')]; });
