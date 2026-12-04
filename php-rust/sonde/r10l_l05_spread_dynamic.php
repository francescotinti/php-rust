<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function r2($a,$b){return "r2:$a:$b";}
function byr(&$a,$b=0){$a++;return "byr:$a:$b";}
function ty(int $a,float|string $b='s'){return "ty:".json_encode([$a,$b]);}
class S{function m($a,$b=2,$c=3){return "m:$a:$b:$c";} static function s($a,$b=2,$c=3){return "s:$a:$b:$c";} function __invoke($a,$b=2,$c=3){return "i:$a:$b:$c";} private function pv($a,$b=1){return "pv:$a:$b";} function go(){$g=[$this,'pv'];return $g(...['b'=>2,'a'=>1]);} function go2(){$m='pv';return $this->$m(...['b'=>2,'a'=>1]);} function go3(){$m='s';return static::$m(...['a'=>1],...[5]);}}
class MC{ function __call($n,$x){return $n.json_encode($x);} static function __callStatic($n,$x){return "S".$n.json_encode($x);} }
$GLOBALS['fs']=['f','\\f',f(...),fn($a,$b=2,$c=3)=>"c:$a:$b:$c",function($a,$b=2,$c=3){return "c2:$a:$b:$c";},[new S,'m'],'S::s',['S','s'],new S,(new S)->m(...),S::s(...)];
function each_f($fn){$o=[];foreach($GLOBALS['fs'] as $i=>$g){try{$o[]=$fn($g);}catch(Throwable $e){$o[]=get_class($e).':'.$e->getMessage();}}return $o;}
t(fn()=>each_f(fn($g)=>$g(...['a'=>1],...[2])));
t(fn()=>each_f(fn($g)=>$g(...['b'=>1],...[2])));
t(fn()=>each_f(fn($g)=>$g(...['c'=>1,'a'=>0])));
t(fn()=>each_f(fn($g)=>$g(...['a'=>1],...[2],...['c'=>5])));
t(fn()=>each_f(fn($g)=>$g(...['a'=>1],...['a'=>2])));
t(fn()=>each_f(fn($g)=>$g(...[1],...['a'=>2])));
t(fn()=>each_f(fn($g)=>$g(...[1,2,3,4],...['z'=>2])));
t(fn()=>each_f(fn($g)=>$g(...['b'=>5])));
t(fn()=>each_f(fn($g)=>$g(...[1,'c'=>5])));
t(fn()=>each_f(fn($g)=>$g(1,...['c'=>5])));
t(fn()=>each_f(fn($g)=>$g(1,...['c'=>5],...[8])));
t(fn()=>each_f(fn($g)=>$g(...['a'=>1,'b'=>2,'c'=>3])));
t(fn()=>each_f(fn($g)=>$g(...[])));
t(fn()=>each_f(fn($g)=>$g(...new ArrayIterator(['b'=>7,'a'=>1]))));
t(fn()=>each_f(fn($g)=>$g(...(function(){yield 'a'=>1;yield 'c'=>2;})())));
t(fn()=>(new S)->go());
t(fn()=>(new S)->go2());
t(fn()=>(new S)->go3());
t(function(){$g=[new S,'pv'];return $g(...['a'=>1]);});
t(function(){$g='r2';return $g(...['b'=>1]);});
t(function(){$g='r2';return $g(...['a'=>1]);});
t(function(){$g='r2';return $g(...['a'=>1],...[2]);});
t(function(){$g='ty';return $g(...['a'=>1,'b'=>2]);});
t(function(){$g='ty';return $g(...['b'=>'x','a'=>'1']);});
t(function(){$g='ty';return $g(...['a'=>1],...[2]);});
t(function(){$g='byr';$x=1;$r=$g(...['a'=>$x]);return [$r,$x,e()];});
t(function(){$g='byr';$x=1;$arr=['a'=>&$x];$r=$g(...$arr);return [$r,$x,e()];});
t(function(){$g='byr';$arr=['a'=>1,'b'=>2];$r=$g(...$arr);return [$r,$arr,e()];});
t(function(){$g='byr';$arr=[1,2];$r=$g(...$arr);return [$r,$arr,e()];});
t(function(){$arr=['a'=>1,'b'=>2];$r=byr(...$arr);return [$r,$arr,e()];});
t(function(){$g=[new MC,'x'];return $g(...['a'=>1],...[2]);});
t(function(){$g='MC::y';return $g(...['a'=>1,'b'=>2]);});
t(function(){$g=new MC;return $g->zz(...['a'=>1],...[2]);});
t(function(){$m='zz';return MC::$m(...[1],...['b'=>2],...[3]);});
t(function(){$g='nope';return $g(...['a'=>1]);});
t(function(){$g='S::nope';return $g(...['a'=>1]);});
t(function(){$g=5;return $g(...['a'=>1]);});
t(function(){$m='m';return (new S)->$m(...['c'=>1,'a'=>2]);});
t(function(){$c='S';return (new $c)->m(...['b'=>1,'a'=>2]);});
t(function(){$c='S';return $c::s(...['b'=>1,'a'=>2]);});
t(function(){$c='S';return $c::s(...['b'=>1],...[2]);});
