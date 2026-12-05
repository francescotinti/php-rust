<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function g2($a=1,$b=2,...$r){return [$a,$b,$r];}
function gen(){yield 'b'=>7;yield 'a'=>8;}
function gen2(){yield 1;yield 2;yield 'z'=>3;}
function gen3(){yield 'a'=>1;yield 5;}
class It implements IteratorAggregate{function __construct(public $d){} function getIterator():Iterator{return new ArrayIterator($this->d);}}
class Q{function m($a=1,$b=2,...$r){return [$a,$b,$r];} static function s($a=1,$b=2){return [$a,$b];} function __invoke($a=1,$b=2){return [$a,$b];} function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}}
t(function(){$f='g2';return $f(...gen());});
t(function(){$f='g2';return $f(...gen2());});
t(function(){$f='g2';return $f(...gen3());});
t(function(){$f='g2';return $f(...new ArrayIterator(['b'=>1,'a'=>2]));});
t(function(){$f='g2';return $f(...new It(['b'=>1]));});
t(function(){$f='g2';return $f(...new It([1,2,3]));});
t(function(){$f='g2';return $f(...new ArrayObject(['b'=>1,'q'=>2]));});
t(function(){$f='g2';return $f(...[]);});
t(function(){$f='g2';return $f(...[], ...['b'=>1]);});
t(function(){$f='g2';return $f(...['b'=>1], ...[]);});
t(function(){$f='g2';return $f(...[1], ...['b'=>1], ...['c'=>1]);});
t(function(){$f='g2';return $f(5, ...['b'=>1]);});
t(function(){$f='g2';return $f(5, 6, ...['b'=>1]);});
t(function(){$f='g2';return $f(...null);});
t(function(){$f='g2';return $f(...5);});
t(function(){$f='g2';return $f(..."ab");});
t(function(){$f='g2';return $f(...new stdClass);});
t(function(){$f='g2';$a=['b'=>1];$r=&$a;return $f(...$r);});
t(function(){$f='g2';$a=[1,2];$r=&$a;return $f(...$r);});
t(function(){$f='g2';$x=5;$a=['b'=>&$x];$r=$f(...$a);return [$r,$x];});
t(function(){$f=function(&$a,&$b=null){$a="A";$b="B";};$x=1;$y=2;$arr=[&$x,&$y];$f(...$arr);return [$x,$y];});
t(function(){$f=function(&$a,&$b=null){$a="A";$b="B";};$arr=[1,2];$f(...$arr);return $arr;});
t(function(){$f=function(&$a,&$b=null){$a="A";$b="B";};$arr=['b'=>1,'a'=>2];$f(...$arr);return $arr;});
t(function(){$f=function(&...$r){foreach($r as &$v)$v="R";};$arr=[1,'k'=>2];$f(...$arr);return $arr;});
t(function(){$o=new Q;$m='m';return $o->$m(...['b'=>1,'z'=>2]);});
t(function(){$o=new Q;$m='nope';return $o->$m(...['b'=>1,'z'=>2]);});
t(function(){$o=new Q;return $o->nope(...['b'=>1,3]);});
t(function(){$o=new Q;return $o->nope(1,...['b'=>1]);});
t(function(){$c='Q';$m='s';return $c::$m(...['b'=>1]);});
t(function(){$c='Q';return $c::nope(...['b'=>1]);});
t(function(){$c='Q';return $c::s(...gen());});
t(function(){$o=new Q;return $o(...['b'=>1]);});
t(function(){$o=new Q;return $o(...gen());});
t(function(){$f=[new Q,'m'];return $f(...['b'=>1]);});
t(function(){$f=['Q','s'];return $f(...['b'=>1]);});
t(function(){$f='Q::s';return $f(...['b'=>1]);});
t(function(){$f=[new Q,'nope'];return $f(...['b'=>1]);});
t(function(){$f='strlen';return $f(...['string'=>'abc']);});
t(function(){$f='str_replace';return $f(...['subject'=>'abc','search'=>'a','replace'=>'x']);});
t(function(){$f='in_array';return $f(...['haystack'=>[1,2],'needle'=>2]);});
t(function(){$f='array_slice';return $f(...['array'=>[1,2,3],'offset'=>1]);});
t(function(){$f='array_slice';return $f([1,2,3],...['length'=>1,'offset'=>1]);});
t(function(){$f='implode';return $f(...['separator'=>',','array'=>[1,2]]);});
t(function(){$f='g2';return $f(...['0'=>1,'1'=>2]);});
t(function(){$f='g2';return $f(...[5=>1,9=>2]);});
t(function(){$f='g2';return $f(...['a'=>1,'a '=>2]);});
t(function(){$f='g2';return $f(...[''=>1]);});
t(function(){$f=fn(...$r)=>$r;return $f(...[''=>1,'x y'=>2,'0x'=>3]);});
t(function(){$f=fn(...$r)=>$r;return $f(...gen2());});
t(function(){$f=fn($a,...$r)=>func_get_args();return $f(...[1,2,'k'=>3]);});
t(function(){$f=fn($a,$b=5,$c=6)=>func_num_args();return $f(...['a'=>1]);});
t(function(){$f=fn($a,$b=5,$c=6)=>func_num_args();return $f(...['a'=>1,'b'=>2]);});
t(function(){$f=function($a,$b=5,$c=6){return func_get_args();};return $f(...[1,'b'=>2]);});
