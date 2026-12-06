<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function tr($e){return array_map(fn($f)=>($f['class']??'').($f['function']??'').':'.json_encode($f['args']??null),array_slice($e->getTrace(),0,2));}
function tt(callable $f){try{return $f();}catch(\Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine(),tr($e)];}}
function g($a,$b=2){yield $a;yield $b;} function gv($a=1,...$r){yield $a;yield from $r;}
class G{function m($a,$b=2){yield $a;yield $b;} static function s($a=1,...$r){yield $a;yield from $r;} function o($a=1,$b){yield $a;yield $b;}}
$o=new G;$c='G';$mm='m';
t(fn()=>tt(fn()=>iterator_to_array($o->m(...['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->m(...['b'=>1],...[5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->m(...[5],...['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->m(...['b'=>1],...['b'=>5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->m(...['b'=>1],...['a'=>5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->$mm(...['b'=>1],...['a'=>5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->m(...['zz'=>1,5]),false)));
t(fn()=>tt(fn()=>iterator_to_array(G::s(...['x'=>1],...[5,6]),false)));
t(fn()=>tt(fn()=>iterator_to_array(G::s(...['x'=>1],...['x'=>6]),false)));
t(fn()=>tt(fn()=>iterator_to_array($c::s(...['x'=>1],...[5,6]),false)));
t(fn()=>tt(fn()=>iterator_to_array(G::s(...['a'=>1],...[5,6]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->o(...['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->o(...['a'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->o(...['b'=>1],...[5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->o(...['a'=>1],...[5]),false)));
t(fn()=>tt(fn()=>iterator_to_array($o->o(...['a'=>1],...[5],...['b'=>6]),false)));
t(fn()=>tt(fn()=>iterator_to_array(g(...['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array(g(b:1),false)));
t(fn()=>tt(fn()=>iterator_to_array(gv(...['x'=>1],...[5,6]),false)));
t(fn()=>tt(fn()=>iterator_to_array(call_user_func_array('g',['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array(call_user_func_array([$o,'m'],['b'=>1]),false)));
t(fn()=>tt(fn()=>iterator_to_array(call_user_func_array([$o,'o'],['a'=>1]),false)));
