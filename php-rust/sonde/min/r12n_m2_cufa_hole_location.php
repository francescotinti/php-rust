<?php
function f($a,$b){return 1;}
class K{function m($a,$b){return 1;} static function s($a,$b){return 1;} function __invoke($a,$b){return 1;}}
function loc($f){try{$f();return 'none';}catch(ArgumentCountError $e){return $e->getLine().'/'.count($e->getTrace());}}
echo "#1 ",loc(fn()=>call_user_func_array('f',['b'=>1])),"\n";
echo "#2 ",loc(fn()=>call_user_func_array([new K,'m'],['b'=>1])),"\n";
echo "#3 ",loc(fn()=>call_user_func_array('K::s',['b'=>1])),"\n";
echo "#4 ",loc(fn()=>call_user_func_array(new K,['b'=>1])),"\n";
echo "#5 ",loc(function(){$g='f';return $g(...['b'=>1]);}),"\n";
echo "#6 ",loc(function(){$c=function($a,$b){return 1;};return call_user_func_array($c,['b'=>1]);}),"\n";
echo "#7 ",loc(fn()=>f(b:1)),"\n";
call_user_func_array('f',['b'=>1]);
