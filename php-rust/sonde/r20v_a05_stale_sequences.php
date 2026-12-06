<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function v(...$r){return bt().'|'.json_encode(func_get_args()).func_num_args();}
function n($a=0){return bt().'|'.json_encode(func_get_args()).func_num_args();}
function n2($a=0,$b=0){return bt().'|'.json_encode(func_get_args()).func_num_args();}
function vv($a=0,...$r){$r['k']=5;$r['x']=6;return bt().'|'.json_encode(func_get_args()).func_num_args();}
function rec($d,...$r){if($d>0)return rec($d-1,...($d%2?['k'=>$d]:[$d,$d])).' / '.bt();return bt();}
function rec2($d,...$r){$r['k']=1;if($d>0)return rec2($d-1,...($d%2?['j'=>$d]:['k'=>$d])).' / '.json_encode(func_get_args());return bt();}
t(fn()=>[v(k:1),n(1,2,3),v(),v(1),n()]);
t(fn()=>[n(1,'k','x'),vv(),vv(1),vv(1,2)]);
t(fn()=>[n('k','k'),vv(),vv(x:1),vv(z:1)]);
t(fn()=>[v(k:1,j:2),v(),v(k:3)]);
t(fn()=>[v(...['k'=>1]),n(...[1,2]),n2(...[1,2,3,4]),v(...[])]);
t(fn()=>[call_user_func_array('v',['k'=>1]),call_user_func_array('n',[1,2]),call_user_func_array('v',[]),call_user_func_array('n2',['b'=>1])]);
t(fn()=>rec(1));
t(fn()=>rec(2));
t(fn()=>rec(3));
t(fn()=>rec(4,k:9));
t(fn()=>rec2(1));
t(fn()=>rec2(2));
t(fn()=>rec2(3,k:7));
t(fn()=>rec2(3,7,8));
t(function(){$o=[];for($i=0;$i<4;$i++){$o[]=$i%2?v(k:$i):n($i,$i,'k');}return $o;});
t(function(){$o=[];for($i=0;$i<4;$i++){$o[]=$i%2?vv(k:$i):vv($i,$i);}return $o;});
t(function(){$o=[];for($i=0;$i<3;$i++){try{v(k:1,k:2);}catch(Error $e){$o[]=$e->getMessage();}$o[]=v();$o[]=n(1,2);}return $o;});
t(function(){$o=[];try{n2(zz:1);}catch(Error $e){$o[]=$e->getMessage();}$o[]=n2(1,2,3);$o[]=v();return $o;});
t(function(){$o=[];try{vv(1,a:2,k:3);}catch(Error $e){$o[]=$e->getMessage();}$o[]=vv();$o[]=vv(k:1);return $o;});
t(fn()=>array_map('v',[1,2],[3,4]));
t(fn()=>array_map('vv',[1,2]));
t(fn()=>[v(k:1),array_map('v',[1])]);
t(fn()=>[vv(k:1),array_map('n',[1],[2])]);
t(function(){$a=['k'=>1,'j'=>2];usort($a,fn(...$r)=>count(func_get_args())-2);return [v(k:1),v()];});
t(fn()=>[v(k:1,x:2),vv(x:1),vv(q:1),v(x:9)]);
t(fn()=>[vv(1,k:1),vv(1,2,k:1),vv(1,2,x:1,q:2)]);
t(fn()=>[vv(...[1,2,'x'=>1]),vv(...['q'=>1]),vv(...[1],...['x'=>2])]);
t(fn()=>[call_user_func_array('vv',[1,2,'x'=>1]),call_user_func_array('vv',['q'=>1,'k'=>2])]);
