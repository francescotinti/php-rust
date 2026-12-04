<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
function r2($a,$b){return "r2:$a:$b";}
function ty(int $a,string $b='s'){return "ty:$a:$b";}
class S{public $v; function __construct($a=0,$b=0,$c=0){$this->v="$a:$b:$c";} function m($a,$b=2,$c=3){return "m:$a:$b:$c";} static function s($a,$b=2,$c=3){return "s:$a:$b:$c";} }
class S2 extends S{ function m($a,$b=2,$c=3){return parent::m(...['c'=>$c],...[]) ;} function m2(){return parent::m(...['a'=>1],...[5]);} static function s2(){return static::s(...['a'=>1],...[5,6]);} function m3(){return $this->m(...['c'=>1,'a'=>2]);} function m4(){return self::s(...[1],...['c'=>4]);}}
t(fn()=>f(...['a'=>1],...[2]));
t(fn()=>f(...['a'=>1],...[2,3]));
t(fn()=>f(...['a'=>1],...[2,3,4]));
t(fn()=>f(...['b'=>1],...[2]));
t(fn()=>f(...['c'=>1],...[2]));
t(fn()=>f(...['a'=>1,'b'=>2],...[3]));
t(fn()=>f(...['a'=>1],...[2],...['c'=>9]));
t(fn()=>f(...['a'=>1],...[2],...['b'=>9]));
t(fn()=>f(...['a'=>1],...['a'=>2]));
t(fn()=>f(...['z'=>1],...[2]));
t(fn()=>f(...[],...['a'=>1],...[],...[2]));
t(fn()=>f(...['a'=>1,2]));
t(fn()=>f(...['a'=>1,0=>2]));
t(fn()=>f(...[1],...['b'=>1,5=>2]));
t(fn()=>f(...[1,2],c:5));
t(fn()=>f(...[1,2],b:5));
t(fn()=>f(...['a'=>1],b:5));
t(fn()=>f(...['a'=>1],a:5));
t(fn()=>f(...['b'=>1],...[7],a:5));
t(fn()=>f(1,...['c'=>1],...[7]));
t(fn()=>f(1,...['b'=>1],...[7]));
t(fn()=>r2(...['b'=>1]));
t(fn()=>r2(...['a'=>1]));
t(fn()=>r2(...['a'=>1],...[2]));
t(fn()=>r2(...['b'=>1],...[2]));
t(fn()=>ty(...['a'=>1],...['x']));
t(fn()=>ty(...['a'=>1],...[5]));
t(fn()=>ty(...['a'=>'1']));
t(fn()=>(new S)->m(...['a'=>1],...[2]));
t(fn()=>(new S)->m(...['b'=>1],...[2]));
t(fn()=>(new S)->m(...['a'=>1],...[2],c:7));
t(fn()=>S::s(...['a'=>1],...[2]));
t(fn()=>S::s(...['c'=>1],...[2]));
t(fn()=>S::s(...['a'=>1],...['a'=>2]));
t(fn()=>(new S(...['a'=>1],...[2]))->v);
t(fn()=>(new S(...['b'=>1],...[2]))->v);
t(fn()=>(new S(...[1],...['c'=>2]))->v);
t(fn()=>(new S(...['a'=>1,0=>2]))->v);
t(fn()=>(new S2)->m(1,2,9));
t(fn()=>(new S2)->m2());
t(fn()=>S2::s2());
t(fn()=>(new S2)->m3());
t(fn()=>(new S2)->m4());
t(function(){$a=['a'=>1];$b=[2];return f(...$a,...$b);});
t(function(){$a=['a'=>1];$b=[2];$r=f(...$a,...$b);return [$r,$a,$b];});
t(fn()=>f(...(function(){yield 'a'=>1;})(),...(function(){yield 2;})()));
t(fn()=>f(...new ArrayIterator(['a'=>1]),...new ArrayIterator([2])));
