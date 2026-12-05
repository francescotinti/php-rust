<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function f($a=1,$b=2,$c=3){return [$a,$b,$c,func_num_args()];}
function fr(&$a,$b=2){$a.="!";return [$a,$b];}
function fv($a,...$r){return [$a,$r];}
function ft(int $a,string $b="b"){return [$a,$b];}
function gk(){yield 'b'=>1;yield 'a'=>2;}
function gi(){yield 1;yield 2;}
function gm(){yield 0=>1;yield 'c'=>2;}
function gd(){yield 'a'=>1;yield 'a'=>2;}
class IA implements IteratorAggregate{function __construct(public $d){} function getIterator():Iterator{return new ArrayIterator($this->d);}}
class K{function m($a=1,$b=2){return [$a,$b];} static function s($a=1,$b=2){return [$a,$b];} function __invoke($a=1,$b=2){return [$a,$b];}}
t(function(){$g='f';return $g(...gk());});
t(function(){$g='f';return $g(...gi());});
t(function(){$g='f';return $g(...gm());});
t(function(){$g='f';return $g(...gd());});
t(function(){$g='f';return $g(...new ArrayIterator(['c'=>9,'a'=>8]));});
t(function(){$g='f';return $g(...new ArrayIterator([7,8]));});
t(function(){$g='f';return $g(...new IA(['b'=>5]));});
t(function(){$g='f';return $g(...new ArrayObject(['b'=>5,'c'=>6]));});
t(function(){$g='f';return $g(...[]);});
t(function(){$g='f';return $g(...[],...[]);});
t(function(){$g='f';return $g(...[1],...['c'=>5]);});
t(function(){$g='f';return $g(...[1],...[2],...[3],...[4]);});
t(function(){$g='f';$a=['b'=>5];$r=&$a;return $g(...$r);});
t(function(){$g='f';$a=[5,6];$r=&$a;return $g(...$r);});
t(function(){$g='f';$x=5;$a=['b'=>&$x];$r=$g(...$a);$x=6;return $r;});
t(function(){$g='fr';$x="s";$a=[&$x];$r=$g(...$a);return [$r,$x];});
t(function(){$g='fr';$x="s";$a=['a'=>&$x];$r=@$g(...$a);return [$r,$x];});
t(function(){$g='fr';$a=["s"];$r=$g(...$a);return [$r,$a];});
t(function(){$g='fr';$a=['b'=>1,'a'=>"s"];$r=@$g(...$a);return [$r,$a];});
t(function(){$g='fv';return $g(...gk());});
t(function(){$g='fv';return $g(...[1,2,3]);});
t(function(){$g='fv';return $g(...[1,2],...['z'=>3]);});
t(function(){$g='fv';return $g(...new ArrayIterator(['z'=>3,'a'=>1]));});
t(function(){$g='ft';return $g(...['b'=>5,'a'=>"7"]);});
t(function(){$g='ft';return $g(...["7",5]);});
t(function(){$g='ft';return $g(...gk());});
t(function(){$g='f';return $g(...5);});
t(function(){$g='f';return $g(...null);});
t(function(){$g='f';return $g(...new stdClass);});
t(function(){$g='f';return $g(..."abc");});
t(function(){$g=[new K,'m'];return $g(...gk());});
t(function(){$g='K::s';return $g(...gk());});
t(function(){$g=new K;return $g(...gk());});
t(function(){$g=fn($a=1,$b=2)=>[$a,$b];return $g(...gk());});
t(function(){$g=f(...);return $g(...gk());});
t(function(){$g=(new K)->m(...);return $g(...new ArrayIterator(['b'=>4]));});
t(function(){$g='strtoupper';return $g(...['string'=>'abc']);});
t(function(){$g='str_replace';return $g(...['subject'=>'abc','search'=>'a','replace'=>'z']);});
t(function(){$g='str_replace';return $g(...new ArrayIterator(['a','z','abc']));});
t(function(){$g='array_merge';return $g(...[[1],[2]]);});
t(function(){$g='array_merge';return $g(...['x'=>[1],'y'=>[2]]);});
t(function(){$g='max';return $g(...[1,5,3]);});
t(function(){$g='f';return $g(...[1,2,3,4,5]);});
t(function(){$g='f';return $g(...['a'=>1,'zz'=>2]);});
t(function(){$g='f';return $g(...[0=>1,1=>2],...[2=>3]);});
t(function(){$g='f';return $g(...[5=>1,9=>2]);});
t(function(){$g='f';return $g(...['0'=>1,'1'=>2]);});
t(function(){$g='f';return $g(...['01'=>1]);});
t(function(){$g='f';return $g(...[''=>1]);});
t(function(){$g='f';return $g(1,...['c'=>1]);});
t(function(){$g='f';return $g(1,2,...['b'=>1]);});
function hh(...$a){$g='f';return $g(...$a);}
t(function(){return hh(c:5,a:6);});
t(function(){return hh(1,2,c:5);});
function h2(...$a){return f(...$a);}
t(function(){return h2(b:5);});
function h3(...$a){return (new K)->m(...$a);}
t(function(){return h3(b:5);});
function h4(...$a){return K::s(...$a);}
t(function(){return h4(b:5);});
t(function(){$h=function(...$a){return new K(...$a);};return get_class($h());});

