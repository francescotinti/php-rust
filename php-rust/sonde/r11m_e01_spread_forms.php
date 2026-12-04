<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function v($a,...$r){return json_encode([$a,$r]);}
function r(&$a,$b=1){$a.='!';return $a.$b;}
class S{ function m($a,$b=2,$c=3){return "m:$a:$b:$c";} static function s($a,$b=2,$c=3){return "s:$a:$b:$c";} function __call($n,$a){return $n.json_encode($a);} static function __callStatic($n,$a){return 'st'.$n.json_encode($a);} function __invoke($a,$b=2){return "i:$a:$b";} }
class T{ function __construct(public $a=1,public $b=2,public $c=3){} }
t(fn()=>f(...[1],...['c'=>5]));
t(fn()=>f(...['c'=>5],...['a'=>1]));
t(fn()=>f(...['a'=>1],...[7]));
t(fn()=>f(...['b'=>1],...[7]));
t(fn()=>f(...['a'=>1],...[7],...[8]));
t(fn()=>f(...['a'=>1],...[7,8]));
t(fn()=>f(...['a'=>1],...[7,8,9]));
t(fn()=>f(...['a'=>1,'b'=>2],...[7],...['c'=>1]));
t(fn()=>f(1,...['b'=>4],...[5]));
t(fn()=>f(1,...[2],c:9));
t(fn()=>f(...[1,2],c:9));
t(fn()=>f(...[1,2,3],c:9));
t(fn()=>f(...new ArrayIterator(['a'=>1,'c'=>4])));
t(fn()=>f(...(function(){yield 'b'=>1;yield 'a'=>0;})()));
t(fn()=>f(...(function(){yield 'b'=>1;yield 0=>0;})()));
t(fn()=>f(...(function(){yield 0=>1;yield 0=>0;})()));
t(fn()=>v(...['a'=>1],...[7]));
t(fn()=>v(...['x'=>1],...[7]));
t(fn()=>v(...[7],...['x'=>1,'a'=>3]));
t(fn()=>v(...[7,8],...['x'=>1],...['y'=>3]));
t(fn()=>v(...['x'=>1,'x2'=>2],...[7,8]));
t(function(){$g='f';return $g(...['a'=>1],...[7,8]);});
t(function(){$g='f';return $g(...['a'=>1],...[7],...[8]);});
t(function(){$g='f';return $g(...['a'=>1],...[7],...['c'=>8]);});
t(function(){$g='v';return $g(...['x'=>1],...[7]);});
t(function(){$g='v';return $g(...['x'=>1],...[7],...['y'=>2]);});
t(function(){$g=f(...);return $g(...[1],...['c'=>1]);});
t(function(){$g=new S;return $g(...['a'=>1],...[7]);});
t(function(){$g=[new S,'m'];return $g(...['a'=>1],...[7]);});
t(function(){$g=[new S,'zz'];return $g(...['c'=>1],...[7]);});
t(function(){$g='S::s';return $g(...['a'=>1],...[7]);});
t(function(){$g='S::zz';return $g(...['a'=>1],...[7]);});
t(function(){$g=['S','zz'];return $g(...[7],...['a'=>1]);});
t(fn()=>(new S)->m(...[1],...['c'=>5]));
t(fn()=>(new S)->zz(...[1],...['c'=>5]));
t(fn()=>S::s(...[1],...['c'=>5]));
t(fn()=>S::zz(...[1],...['c'=>5]));
t(fn()=>json_encode(new T(...[1],...['c'=>5])));
t(fn()=>json_encode(new T(...['c'=>5,'a'=>0])));
t(function(){$x='q';$g='r';return [$g(...['a'=>&$x]),$x];});
t(function(){$x='q';$a=['a'=>&$x,'b'=>2];return [r(...$a),$x];});
t(function(){$x='q';$a=['b'=>2,'a'=>&$x];$g='r';return [$g(...$a),$x];});
t(function(){$a=['b'=>2,'a'=>'q'];$g='r';return [$g(...$a),$a,e()];});
t(function(){$a=['q'];$g='r';return [$g(...$a),$a,e()];});
t(fn()=>e());

