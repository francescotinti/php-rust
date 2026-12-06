<?php declare(strict_types=1);
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function p1(int ...$r){return $r;}
function p2($a,int ...$r){return $r;}
function p3($a=1,$b=2,int ...$r){return $r;}
function p4(string $a,int &...$r){return $r;}
class P{function m($a=1,array ...$r){return count($r);} static function s(int $a=0,?P ...$r){return count($r);} function __construct(int|string ...$r){$this->v=$r;} public $v;}
t(fn()=>p1(a:'9'));
t(fn()=>p1(a:1,b:'9'));
t(fn()=>p1(a:1,b:2,c:'9'));
t(fn()=>p1(1,a:'9'));
t(fn()=>p1(1,2,a:1,b:'9'));
t(fn()=>p1(1,'9',a:1));
t(fn()=>p1('9',a:'y'));
t(fn()=>p1(...[1,2,'a'=>1,'b'=>'9']));
t(fn()=>p1(...[1],...['a'=>'9']));
t(fn()=>call_user_func_array('p1',[1,2,'a'=>1,'b'=>'9']));
t(fn()=>call_user_func_array('p1',['a'=>1,'b'=>'9']));
t(fn()=>p2(1,a2:'9'));
t(fn()=>p2(a:1,b:'9'));
t(fn()=>p2(a:1,b:2,c:'9'));
t(fn()=>p2(b:2,c:'9',a:1));
t(fn()=>p2(1,2,3,b:2,c:'9'));
t(fn()=>p3(z:'9'));
t(fn()=>p3(b:5,z:'9'));
t(fn()=>p3(a:5,y:1,z:'9'));
t(fn()=>p3(1,y:1,z:'9'));
t(fn()=>p3(1,2,3,y:1,z:'9'));
t(fn()=>p3(1,2,3,'9',y:1));
t(fn()=>call_user_func_array('p3',['b'=>1,'y'=>1,'z'=>'9']));
t(function(){$f='p3';return $f(...['y'=>1,'z'=>'9']);});
t(function(){$f='p3';return $f(...[1,2,3],...['y'=>1,'z'=>'9']);});
t(function(){$v=1;$w='9';return p4('s',$v,k:$w);});
t(function(){$v=1;$w='9';$u=2;return p4('s',k:$v,j:$u,l:$w);});
t(function(){$v=1;$w='9';return call_user_func_array('p4',['s',&$v,'k'=>&$w]);});
t(function(){$v=1;$w='9';$u=3;return call_user_func_array('p4',['a'=>'s','j'=>&$v,'k'=>&$u,'l'=>&$w]);});
t(fn()=>(new P)->m(x:[1],y:2));
t(fn()=>(new P)->m(1,[1],x:[1],y:2));
t(fn()=>(new P)->m(...[1,[1],'9'=>[1],'y'=>2]));
t(fn()=>P::s(x:null,y:new P,z:5));
t(fn()=>P::s(1,null,x:null,z:5));
t(fn()=>call_user_func_array('P::s',['a'=>1,'9'=>null,'z'=>5]));
t(fn()=>new P(1,x:'a',y:[1]));
t(fn()=>new P(x:'a',y:1,z:1.5,w:[1]));
t(fn()=>new P(...['9'=>'a','y'=>null]));
