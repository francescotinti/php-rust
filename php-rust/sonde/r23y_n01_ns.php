<?php
namespace { function gf($a=1,$b=2){return [$a,$b];} function gv($a=1,...$r){return [$a,$r];} }
namespace N {
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function loc($a=1,...$r){return [$a,$r];}
class C{static function s($a=1,$b=2){return [$a,$b];} function __call($n,$x){return [$n,$x];}}
enum Z:int{case Zero=0;case One=1;}
t(fn()=>strlen(...['k'=>1,'abc']));
t(fn()=>strlen(...['string'=>'ab'],...[]));
t(fn()=>max(...['k'=>1,5]));
t(fn()=>max(...['k'=>1],...[5]));
t(fn()=>str_replace(...['search'=>'a'],...['b','abc']));
t(fn()=>implode(...['separator'=>',',[1,2]]));
t(fn()=>gf(...['zz'=>1,5]));
t(fn()=>gf(...['b'=>1],...[5]));
t(fn()=>gf(...['b'=>1],...['b'=>2]));
t(fn()=>gf(...[5],b: 6));
t(fn()=>gf(...['b'=>5],b: 6));
t(fn()=>gv(...['k'=>1],...[5],...['k'=>2]));
t(fn()=>gv(...['k'=>1,5]));
t(fn()=>loc(...['k'=>1,5]));
t(fn()=>loc(...['k'=>1],...[5]));
t(fn()=>loc(...['k'=>1],...['k'=>5]));
t(fn()=>\gf(...['a'=>1,5]));
t(fn()=>C::s(...['a'=>1,5]));
t(fn()=>(new C)->zz(...['a'=>1,5]));
t(fn()=>Z::from(...['k'=>1,5]));
t(fn()=>Z::tryFrom(...['value'=>1,[]]));
t(fn()=>array_map(...['callback'=>fn($x)=>$x+1,[1,2]]));
t(fn()=>in_array(...['needle'=>1],...[[1]]));
t(fn()=>count(...['value'=>[1,2],5]));
t(fn()=>sprintf(...['format'=>'%d-%d',1,2]));
t(fn()=>intdiv(...['num1'=>1,0]));
t(fn()=>array_fill(...['start_index'=>0,-1,'x']));
t(fn()=>str_repeat(...['string'=>'a',-1]));
t(fn()=>range(...['start'=>1,2,0]));
t(fn()=>array_combine(...['keys'=>[1],[1,2]]));
t(fn()=>array_chunk(...['array'=>[1],0]));
t(fn()=>random_int(...['min'=>5,1]));
t(fn()=>json_decode(...['json'=>'[1]',false,0]));
t(fn()=>str_pad(...['string'=>'a',5,'']));
t(fn()=>array_rand(...['array'=>[],1]));
}
