<?php
namespace N;
set_error_handler(function($n,$s,$f,$l){ echo "[", str_replace("\0", '~', $s), "]"; return true; });
function sc($s){ return preg_replace('~\$[0-9a-f]+~', '$H', str_replace("\0", '~', preg_replace('~/[^ :]*/~', '', $s))); }
function t($l,$f){ echo "#$l "; try { $r = $f(); echo sc(is_string($r) ? $r : json_encode($r)), "\n"; } catch(\Throwable $e){ echo get_class($e),':',sc(preg_replace('/, called.*/','',$e->getMessage())),"\n"; } }
interface I { } interface J { }
class Base { function bm(int $x) {} }
t(1, function(){ $c = new class implements I, J { }; return get_class($c); });
t(2, function(){ $c = new class extends Base implements I { }; return get_class($c); });
t(3, function(){ $c = new class extends \ArrayObject { }; return get_class($c); });
t(4, function(){ $c = new class extends Base { }; $c->bm('x'); });
t(5, function(){ $c = new class extends Base { function own(int $x) {} }; $c->own('x'); });
t(6, function(){ $c = new class implements I { }; return $c->nope; });
t(7, function(){ $c = new class extends Base { }; return [(new \ReflectionClass($c))->isAnonymous(), (new \ReflectionClass(new Base))->isAnonymous(), $c instanceof Base, (new \ReflectionClass($c))->getShortName() === get_class($c)]; });
t(8, function(){ $c = new class implements \Countable { function count(): int { return 3; } }; return [count($c), get_class($c)]; });
t(9, function(){ $c = new class { }; return serialize([1, $c]); });
t(10, function(){ $c = new class extends Base { }; return var_export($c, true); });
t(11, function(){ $c = new class { public $p = 1; }; ob_start(); var_dump($c); print_r($c); return ob_get_clean(); });
t(12, function(){ $c = new class { function m() { throw new \RuntimeException('boom ' . static::class); } }; try { $c->m(); } catch (\Exception $e) { return $e->getMessage() . '|' . $e->getTraceAsString() . '|' . json_encode(array_column($e->getTrace(), 'class')); } });
t(13, function(){ $c = new class { }; return (string)$c; });
t(14, function(){ $c = new class { }; trigger_error('user ' . get_class($c), E_USER_WARNING); return 1; });
t(15, function(){ $c = new class { }; throw new \LogicException('mine ' . get_class($c)); });
t(16, function(){ $c = new class { function __call($n, $a) { return $n; } static function __callStatic($n, $a) { return $n; } }; return [$c->x(), $c::y()]; });
t(17, function(){ $c = new class { }; $d = clone $c; return [get_class($c) === get_class($d), $c == $d, $c instanceof $d]; });
t(18, function(){ $f = function(I $i) {}; $f(new class { }); });
t(19, function(){ $c = new class { public I $p; }; $c->p = new class { }; });
t(20, function(){ $c = new class { const C = 1; }; return [$c::C, constant(get_class($c) . '::C'), class_exists(get_class($c)), is_a($c, get_class($c))]; });
