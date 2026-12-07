<?php
function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:",substr($s,0,24),"@$l]"; return true; });
class A { function m(){ return 1; } }
function bad($k){ if ($k==='s') { $c = static function(){}; return $c->bindTo(new A) === null; } if ($k==='m') { return (new A)->m(...)->bindTo(null) === null; } return (function(){})->bindTo(null, 'ArrayObject') === null; }
class DI { public $k; function __construct($k){ $this->k=$k; } function __debugInfo(){ return ['bad'=>bad($this->k)]; } }
class JS implements JsonSerializable { function __construct(public $k){} function jsonSerialize(): mixed { return ['bad'=>bad($this->k)]; } }
class SE { function __construct(public $k){} function __serialize(): array { return ['bad'=>bad($this->k)]; } function __unserialize(array $d): void { bad($d['bad'] ? 's' : 'm'); } }
class CN implements Countable { function __construct(public $k){} function count(): int { return bad($this->k) ? 7 : 8; } }
class AA implements ArrayAccess { function __construct(public $k){} function offsetGet($o): mixed { return bad($this->k); } function offsetSet($o,$v): void { bad($this->k); } function offsetExists($o): bool { return bad($this->k); } function offsetUnset($o): void { bad($this->k); } }
class IT implements Iterator { public $i=0; function __construct(public $k){} function current(): mixed { return bad($this->k); } function key(): mixed { return $this->i; } function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<2; } }
class MG { function __construct(public $k){} function __get($n){ return bad($this->k); } function __set($n,$v){ bad($this->k); } function __isset($n){ return bad($this->k); } function __unset($n){ bad($this->k); } function __call($n,$a){ return bad($this->k); } static function __callStatic($n,$a){ return bad($a[0]); } function __invoke(){ return bad($this->k); } function __clone(){ bad($this->k); } }
class DS { function __construct(public $k){} function __destruct(){ echo "~"; bad($this->k); echo "!"; } }
class HK { public $k='s'; public $v { get => bad($this->k); set { bad($this->k); } } }
foreach (['s','m','i'] as $k) {
  echo "== $k\n";
  t("$k.1", function() use($k){ ob_start(); var_dump(new DI($k)); $o = ob_get_clean(); return str_replace("\n", '|', $o); });
  t("$k.2", function() use($k){ echo "a "; print_r(new DI($k)); echo " z"; return 1; });
  t("$k.3", fn()=> json_encode(['x'=>new JS($k), 'y'=>new JS($k)]));
  t("$k.4", fn()=> strlen(serialize(new SE($k))));
  t("$k.5", fn()=> unserialize('O:2:"SE":1:{s:3:"bad";b:1;}') instanceof SE);
  t("$k.6", fn()=> count(new CN($k)));
  t("$k.7", function() use($k){ $a = new AA($k); return [$a['x'], isset($a['y']), empty($a['z'])]; });
  t("$k.8", function() use($k){ $a = new AA($k); $a['x'] = 1; unset($a['x']); return 'ok'; });
  t("$k.9", fn()=> iterator_to_array(new IT($k)));
  t("$k.10", function() use($k){ $r=[]; foreach (new IT($k) as $i => $v) { $r[] = $v; echo "."; } return $r; });
  t("$k.11", function() use($k){ $m = new MG($k); return [$m->x, isset($m->y)]; });
  t("$k.12", function() use($k){ $m = new MG($k); $m->x = 1; unset($m->x); return 'ok'; });
  t("$k.13", function() use($k){ $m = new MG($k); return [$m->foo(), MG::bar($k), $m()]; });
  t("$k.14", function() use($k){ $m = new MG($k); $n = clone $m; return 'ok'; });
  t("$k.15", function() use($k){ $d = new DS($k); $d = null; return 'ok'; });
  t("$k.16", function() use($k){ new DS($k); return 'ok'; });
  t("$k.17", function() use($k){ $f = function() use($k){ $d = new DS($k); return 'in'; }; return $f(); });
  t("$k.18", function() use($k){ $a=[3,1,2]; usort($a, fn($x,$y)=> bad($k) ? $x<=>$y : 0); return $a; });
  t("$k.19", function() use($k){ $a=[1,2]; array_walk($a, function(&$v) use($k){ $v = bad($k); }); return $a; });
  t("$k.20", fn()=> preg_replace_callback('/b/', fn($m)=> bad($k) ? 'X' : 'Y', 'abcb'));
  t("$k.21", fn()=> array_filter([1,2], fn($v)=> bad($k)));
  t("$k.22", fn()=> array_reduce([1,2], fn($c,$v)=> $c + (int)bad($k), 0));
  t("$k.23", function() use($k){ ob_start(function($b) use($k){ return strtoupper($b) . (bad($k) ? '+' : '-'); }); echo "buf"; ob_end_flush(); return 1; });
  t("$k.24", function() use($k){ ob_start(); echo "in"; bad($k); echo "after"; return ob_get_clean(); });
  t("$k.25", function() use($k){ $g = (function() use($k){ try { yield 1; yield 2; } finally { bad($k); echo "fin "; } })(); $g->current(); unset($g); return 'ok'; });
  t("$k.26", function() use($k){ $h = new HK; $h->k = $k; $h->v = 1; return $h->v; });
  t("$k.27", fn()=> call_user_func('bad', $k));
  t("$k.28", fn()=> call_user_func_array('bad', ['k'=>$k]));
  t("$k.29", fn()=> array_map('bad', [$k, $k]));
  t("$k.30", fn()=> (new ReflectionFunction('bad'))->invoke($k));
  t("$k.31", function() use($k){ try { throw new Exception('x'); } catch (Exception $e) { return bad($k); } finally { bad($k); } });
  t("$k.32", function() use($k){ $s = "v=" . (bad($k) ? 'T' : 'F') . "/" . (bad($k) ? 'T' : 'F'); return $s; });
  t("$k.33", function() use($k){ return match(true) { bad($k) => 'hit', default => 'miss' }; });
  t("$k.34", function() use($k){ switch (bad($k)) { case true: return 'T'; default: return 'F'; } });
  t("$k.35", function() use($k){ $i=0; while (bad($k) && $i++ < 1) { echo "w"; } return $i; });
  t("$k.36", function() use($k){ $r = eval('return bad($k);'); return $r; });
  t("$k.37", function() use($k){ static $once; return $once ??= bad($k); });
  t("$k.38", function() use($k){ list($a, $b) = [bad($k), bad($k)]; return [$a,$b]; });
  t("$k.39", function() use($k){ return sprintf('%s-%s', bad($k) ? 1 : 0, strval(bad($k))); });
}
