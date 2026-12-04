<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function f($a,$b=2,$c=3){return [$a,$b,$c];}
function fr(&$a,$b=2,&$c=null){$a.='!';$c='set';return $b;}
function fv($a,...$r){return [$a,$r];}
class K{function m($a,$b=2,$c=3){return [$a,$b,$c];} static function s($a,$b=2,$c=3){return [$a,$b,$c];} function __invoke($a,$b=2){return [$a,$b];}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}}
$cl=function($a,$b=2)use(&$cl){return [$a,$b];};
t(function(){$g='f';return $g(...['a'=>1],...[9]);});
t(function(){$g='f';return $g(...[1],...['c'=>5],...[9]);});
t(fn()=>f(...['a'=>1],...[9]));
t(fn()=>f(...['c'=>1],...[9,8]));
t(fn()=>f(...['c'=>1],...[9,8,7]));
t(fn()=>fv(...['a'=>1],...[9,8]));
t(fn()=>fv(...['x'=>1],...[9,8]));
t(function(){$g='fv';return $g(...['x'=>1],...[9,8]);});
t(function(){$g='K::zz';return $g(...['b'=>1,'q'=>2]);});
t(fn()=>(new K)->zz(...['b'=>1],...[9]));
t(function(){$s='q';$g='fr';$r=$g(...['a'=>&$s]);return [$s,$r];});
t(function(){$s='q';$z=0;$g='fr';$r=$g($s,...['c'=>&$z]);return [$s,$z,$r];});
t(function(){$s='q';$g='fr';$r=$g(...['b'=>5,'a'=>$s]);return [$s,$r];});
t(function(){$s='q';$r=fr(...['a'=>$s]);return [$s,$r];});
t(function(){$s='q';$a=['a'=>&$s];$r=fr(...$a);return [$s,$r];});
t(function(){$s='q';$r=call_user_func_array('fr',[&$s,'c'=>1]);return [$s,$r];});
t(function(){$g='f';return $g(...new ArrayIterator(['a'=>1,'c'=>2]));});
t(function(){$g='f';return $g(...(function(){yield 'b'=>1;yield 'a'=>2;})());});
t(fn()=>f(...(function(){yield 'b'=>1;yield 'a'=>2;})()));
t(fn()=>f(...(function(){yield 'b'=>1;yield 0=>2;})()));
t(function(){$g='f';return $g(...['a'=>1,'a'=>2]);});
t(function(){$g='f';return $g(1,...['a'=>2]);});
t(function(){$g='f';return $g(...['zz'=>2]);});
t(function(){$g='f';return $g(...['1'=>2,'a'=>3]);});
t(function(){$g='nope';return $g(...['a'=>2]);});
t(function(){$g=[new K,'m'];return $g(...['a'=>1,'b'=>2,'c'=>3,'d'=>4]);});
t(function(){$g='strrev';return $g(...['string'=>'abc']);});
t(function(){$g='str_repeat';return $g(...['times'=>2,'string'=>'ab']);});
t(function(){$g='K::s';return array_map($g,[1],[2]);});
t(function(){$g=(new K)->m(...);return $g(...['c'=>9,'a'=>0]);});
t(function(){$g=K::s(...);return $g(...['b'=>9,'a'=>0]);});
t(function(){$g=Closure::fromCallable([new K,'zz']);return $g(...['b'=>9,'a'=>0]);});
t(function(){$g=(new K)->zz(...);return $g(1,...['b'=>9]);});
