<?php
$log=[]; set_error_handler(function($n,$s,$f,$l) use(&$log){ $log[]="$n:$s@$l"; return true; });
function t($l,$f){ global $log; $log=[]; echo "#$l "; try{ echo json_encode($f()); }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),' @',$e->getLine(); } echo ' | ',implode(';',$log),"\n"; }
class Hooks { static $h=[]; static function add($tag, $cb, $prio=10, $n=1){ self::$h[$tag][$prio][]=[$cb,$n]; }
  static function apply($tag, $value, ...$args){ if(empty(self::$h[$tag])) return $value; ksort(self::$h[$tag]); array_unshift($args, $value);
    foreach(self::$h[$tag] as $cbs) foreach($cbs as [$cb,$n]){ $args[0]=call_user_func_array($cb, array_slice($args,0,$n)); } return $args[0]; }
  static function do($tag, &...$refs){ foreach(self::$h[$tag] ?? [] as $cbs) foreach($cbs as [$cb,$n]) call_user_func_array($cb, $refs); } }
class Plugin { private $pfx='p:'; function filter($v, $extra=null){ return $this->pfx.$v.$extra; } static function sfilter(string $v): string { return strrev($v); }
  #[\Deprecated("use filter", since: "2.0")] function old($v){ return $v.'-old'; }
  function gen($v){ try { yield $v; yield $missing; } finally { } } function __call($n,$a){ return $n.':'.json_encode($a); } }
$p=new Plugin;
Hooks::add('title', [$p,'filter']); Hooks::add('title', 'Plugin::sfilter', 5); Hooks::add('title', $p->filter(...), 20, 2); Hooks::add('title', fn($v)=>ucfirst($v), 30);
Hooks::add('old', [$p,'old']); Hooks::add('old', Closure::fromCallable([$p,'old'])); Hooks::add('magic', [$p,'whatever'], 10, 2); Hooks::add('int', fn(int $v)=>$v+1); Hooks::add('ref', function(&$a){ $a[]='x'; });
Hooks::add('cnt', fn($a,$b)=>$a.$b, 10, 1);
t(1, fn()=>Hooks::apply('title','abc','!'));
t(2, fn()=>Hooks::apply('none','abc'));
t(3, fn()=>Hooks::apply('old','v'));
t(4, fn()=>Hooks::apply('magic','v','w'));
t(5, fn()=>Hooks::apply('int','41'));
t(6, fn()=>Hooks::apply('int',1.5));
t(7, fn()=>Hooks::apply('int','x'));
t(8, function(){ $a=[1]; Hooks::do('ref', $a); return $a; });
t(9, fn()=>Hooks::apply('cnt','v'));
t(10, fn()=>Hooks::apply('title',$undef));
t(11, fn()=>Hooks::apply('int',$undef ?? 1.0));
t(12, fn()=>iterator_to_array($p->gen(1)));
t(13, fn()=>array_map([$p,'old'], [1,2]));
t(14, fn()=>array_map($p->old(...), [1]));
t(15, fn()=>(new ReflectionMethod($p,'old'))->invoke($p, 3));
t(16, fn()=>$p->old($undef));
t(17, fn()=>[$p->old(1), $p->old(2)]);
t(18, fn()=>"{$p->old($nope)}");
t(19, fn()=>usort($GLOBALS['arr'], [$p,'old']));
t(20, function() use($p){ $r=[]; foreach($p->gen('a') as $v){ $r[]=$v; } return $r; });
t(21, function() use($p){ $g=$p->gen('a'); $r=[$g->current()]; $g->next(); $r[]=$g->current(); $g->next(); $r[]=$g->valid(); return $r; });
t(22, fn()=>call_user_func_array([$p,'filter'], ['extra'=>'E','v'=>'V']));
t(23, fn()=>call_user_func_array([$p,'filter'], ['extra'=>'E']));
t(24, fn()=>call_user_func_array($p->filter(...), ['v'=>$nope, 'extra'=>$nope2]));
t(25, fn()=>(function(string ...$parts){ return implode('/', $parts); })(...['a'=>'x','b'=>'y']));
