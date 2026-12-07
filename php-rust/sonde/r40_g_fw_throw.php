<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }

class Container { private $b=[]; function bind($k, callable $f){ $this->b[$k]=$f; } function make($k, ...$a){ try { return ($this->b[$k])(...$a); } catch(InvalidArgumentException $e){ return 'iae'; } }
  function call(callable $f, array $p=[]){ return call_user_func_array($f, $p); } }
class Arr { static function get($a, $k, $d=null){ try { return $a[$k]; } catch(ErrorException $e){ return $d; } }
  static function pluck(array $a, string $k){ return array_map(fn($r)=>$r[$k], $a); } }
class Model { protected $attr=[]; function __get($k){ return $this->attr[$k]; } function __set($k,$v){ $this->attr[$k]=$v; } 
  function getOr($k,$d){ try { return $this->$k; } catch(ErrorException $e){ return $d; } } function total(int $q, float $p){ return $q*$p; } }
function env($k, $d=null){ $v = getenv($k); if($v===false) return $d; return $v; }
function retry(int $n, callable $f){ $i=0; beginning: try { return $f(++$i); } catch(RuntimeException $e){ if($i<$n) goto beginning; throw $e; } }
function tap($v, $f){ $f($v); return $v; }
function rescue(callable $f, $d=null){ try { return $f(); } catch(Throwable $e){ return $d instanceof Closure ? $d($e) : $d; } }
function pipeline(array $stages, $in){ return array_reduce($stages, fn($c,$s)=>$s($c), $in); }
function gen_lines($s){ foreach(explode("\n",$s) as $i=>$l){ try { yield $i => trim($l); } finally { } } }

L::$mode='throw'; set_error_handler('h');
t(1, function(){ $c=new Container; $c->bind("a", fn($x=1)=>$x+$nope); return $c->make("a"); });
t(2, function(){ $c=new Container; $c->bind("a", fn(int $x)=>$x); return $c->make("a", 2.5); });
t(3, function(){ return Arr::get([], "k", "dflt"); });
t(4, function(){ return Arr::get(["k"=>1], "k"); });
t(5, function(){ return Arr::pluck([["a"=>1],["b"=>2]], "a"); });
t(6, function(){ $m=new Model; $m->x=1; return [$m->x, $m->getOr("y","d")]; });
t(7, function(){ $m=new Model; return $m->total("3", "2.5"); });
t(8, function(){ $m=new Model; return $m->total(2.7, 2); });
t(9, function(){ return env("NOPE_X", $u); });
t(10, function(){ return retry(3, function($i){ if($i<3) throw new RuntimeException("r"); return $i.$nope; }); });
t(11, function(){ return tap([1], fn($v)=>$v[5]); });
t(12, function(){ return rescue(fn()=>$u["k"], "resc"); });
t(13, function(){ return rescue(fn()=>[][0], fn($e)=>get_class($e)); });
t(14, function(){ return rescue(function(){ $a=[]; return $a["k"] + "3 x"; }, "d"); });
t(15, function(){ return pipeline([fn($x)=>$x+1, fn($x)=>$x.$u, "strtoupper"], 1); });
t(16, function(){ return iterator_to_array(gen_lines(" a 
 b")); });
t(17, function(){ $o=[]; foreach(gen_lines($u ?? "x") as $k=>$v) $o[]=$v; return $o; });
t(18, function(){ return rescue(fn()=>intdiv(1,0), "div"); });
t(19, function(){ return rescue(fn()=>(new Model)->nokey, "nk"); });
t(20, function(){ $c=new Container; return $c->call(fn($a,$b)=>$a.$b, ["b"=>$u,"a"=>1]); });
t(21, function(){ $c=new Container; return $c->call([new Model,"total"], ["q"=>1.5,"p"=>2]); });
t(22, function(){ return rescue(fn()=>str_repeat("x", $u), "sr"); });
t(23, function(){ return rescue(fn()=>strlen($u), "sl"); });
t(24, function(){ return rescue(fn()=>array_sum([1,"2 x"]), "as"); });
t(25, function(){ return rescue(function(){ $s = "a" . [] ; return $s; }, "a2s"); });
t(26, function(){ return rescue(function(){ try { return $u->p; } finally { echo "f"; } }, "np"); });
t(27, function(){ return rescue(function(){ $x = null; return $x["k"]["j"]; }, "nul"); });
t(28, function(){ return rescue(function(){ $x = "str"; return $x[10]; }, "off"); });
t(29, function(){ return rescue(function(){ return (int)"12abc" + "12abc"; }, "num"); });
t(30, function(){ return rescue(function(){ static $n; $n++; return $n; }, "st"); });
t(31, function(){ return rescue(function(){ $a=[3,1]; usort($a, fn($x,$y)=>$x<=>$nope); return $a; }, "us"); });
t(32, function(){ return rescue(function(){ return sprintf("%d %s", $u, "x"); }, "sp"); });
t(33, function(){ return rescue(function(){ return implode(",", [1,[2]]); }, "im"); });
t(34, function(){ return rescue(function(){ extract(["a"=>1]); return $a.$b; }, "ex"); });
t(35, function(){ return rescue(function(){ return compact("nov"); }, "cp"); });
t(36, function(){ return rescue(function(){ list($a,$b)=[1]; return $a.$b; }, "ls"); });
