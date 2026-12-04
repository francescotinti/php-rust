<?php  namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}
}

namespace Lib { function local($a,$b=2){return 'L'.\j([$a,$b]);} function strrev($string){return 'shadow:'.$string;}
 function gen($a,$b){yield $a;} function refp(&$a,$b=1){$a='R';return $b;} function vr($a,...$r){return \j([$a,$r]);} }
namespace { function globf($a,$b=2){return 'G'.j([$a,$b]);} function local($a,$b=3){return 'GL'.j([$a,$b]);} function gg($a,$b){yield $a;} }
namespace Lib\Sub { use function Lib\local as ll; use function Lib\vr;
 function later2($x,$y=1){return "later2:$x$y";}
  function r1(){return globf(...['b'=>1,'a'=>0]);}
 function r2(){return local(...['b'=>1,'a'=>0]);}
 function r3(){return ll(...['b'=>1,'a'=>0]);}
 function r4(){return \Lib\local(...['b'=>1,'a'=>0]);}
 function r5(){return namespace\later2(...['y'=>2,'x'=>1]);}
 function r6(){return later2(...['y'=>2,'x'=>1]);}
 function r7(){return strrev(...['string'=>'abc']);}
 function r8(){return \strrev(...['string'=>'abc']);}
 function r9(){return strtoupper(...['string'=>'abc']);}
 function r10(){return str_replace(...['subject'=>'aXa','search'=>'X','replace'=>'-']);}
 function r11(){return str_replace(...['X','-','subject'=>'aXa']);}
 function r12(){return array_slice(...['array'=>[1,2,3],'offset'=>1]);}
 function r13(){return vr(...[1,2,'k'=>3]);}
 function r14(){return vr(...[1],...['k'=>3],...[4]);}
 function r15(){return globf(...[1],...['b'=>3]);}
 function r16(){return implode(...['separator'=>',','array'=>[1,2]]);}
 function r17(){return in_array(...['needle'=>1,'haystack'=>[1]]);}
 function r18(){return count(...['value'=>[1,2]]);}
 function r19(){return max(...[1,2,3]);}
 function r20(){return sprintf(...['%s-%s','a','b']);}
 function e1(){return globf(...['zz'=>1]);}
 function e2(){return nope_fn(...['zz'=>1]);}
 function e3(){return globf(...['a'=>1,'a2'=>1]);}
 function e4(){return \get_class(gg(...['a'=>1]));}
 function e5(){return \get_class(\Lib\gen(...['b'=>1]));}
 function e6(){$x=1;$r=\Lib\refp(...['a'=>$x]);return [$x,$r];}
 function e7(){return globf(...[1,2,'a'=>3]);}
 function e8(){return strlen(...['zzz'=>'a']);}
 function e9(){return strlen(...['string'=>'a','x'=>1]);}
 function e10(){return later3(...['p'=>1]);}
 function e11(){ if(!\function_exists('Lib\Sub\cond')){ function cond($p,$q=7){return "cond$p$q";} } return cond(...['q'=>1,'p'=>2]); }
 function e12(){return globf(...new \ArrayIterator(['b'=>5,'a'=>4]));}
 function e13(){return local(...(function(){yield 'b'=>5;yield 'a'=>4;})());}
 function e14(){$f=__NAMESPACE__.'\later2';return $f(...['y'=>'Y','x'=>'X']);}
 function e15(){return \call_user_func_array('later2',['x'=>1]);}
 function e16(){return \call_user_func_array(__NAMESPACE__.'\later2',['y'=>3,'x'=>1]);}
 function e17(){return \call_user_func_array('\Lib\Sub\later2',['y'=>3,'x'=>1]);}
 function e18(){return \array_map(fn($a)=>globf(...$a),[['b'=>1,'a'=>2],[3]]);}
 function e19(){return globf(...['b'=>1],...['a'=>2]);}
 function e20(){return globf(...['b'=>1],...[2]);}
 function e21(){return ucfirst(...['string'=>'x']).lcfirst(...['string'=>'Y']);}
 function e22(){return abs(...['num'=>-1])+floor(...['num'=>1.5]);}
 function later3($p){return "later3$p";}
}
namespace {
foreach(range(1,20) as $i){ t('Lib\Sub\r'.$i); }
foreach(range(1,22) as $i){ t('Lib\Sub\e'.$i); }
}
