<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function s1(...$r){sort($r);return bt().'|'.json_encode(func_get_args());}
function s2(...$r){$x=&$r;return bt().'|'.json_encode(func_get_args());}
function s3(...$r){$f=function()use(&$r){return 1;};return bt().'|'.json_encode(func_get_args());}
function s4(...$r){foreach($r as &$x){}unset($x);return bt().'|'.json_encode(func_get_args());}
function s5(...$r){array_push($r,9);return bt().'|'.json_encode(func_get_args());}
function s6(...$r){end($r);return bt().'|'.json_encode(func_get_args());}
function s7(...$r){$x=&$r['k'];return bt().'|'.json_encode(func_get_args());}
function s8($a,...$r){$x=&$r;throw new Exception('x');}
function s9(...$r){ksort($r);throw new Exception('x');}
function s10(...$r){static $keep;$keep=&$r;return bt();}
function s11(...$r){global $G;$G=&$r;return bt().func_num_args();}
function s12(...$r){preg_match('/a/','a',$r);return bt();}
t(fn()=>s1(3,1,2));
t(fn()=>s1(k:3,j:1));
t(fn()=>s1(3,k:1));
t(fn()=>s2(3,1,2));
t(fn()=>s2(k:3,j:1));
t(fn()=>s2(3,k:1));
t(fn()=>s3(3,1));
t(fn()=>s3(k:3));
t(fn()=>s3(1,k:3));
t(fn()=>s4(3,1));
t(fn()=>s4(k:3));
t(fn()=>s4(1,k:3));
t(fn()=>s5(3,1));
t(fn()=>s5(k:3));
t(fn()=>s5(1,k:3));
t(fn()=>s6(3,1));
t(fn()=>s6(k:3));
t(fn()=>s7(3,1));
t(fn()=>s7(k:3));
t(fn()=>s7(1,k:3));
t(fn()=>s7(j:3));
t(fn()=>s8(1,2,3));
t(fn()=>s8(1,k:3));
t(fn()=>s8(a:1,k:3));
t(fn()=>s9(3,1));
t(fn()=>s9(k:3,j:1));
t(fn()=>s9(1,k:3));
t(fn()=>s10(1,2));
t(fn()=>s10(k:1));
t(fn()=>s11(1,2));
t(fn()=>s11(k:1));
t(fn()=>s12(1,2));
t(fn()=>s12(k:1));
t(fn()=>call_user_func_array('s2',[1,'k'=>2]));
t(fn()=>call_user_func_array('s3',['k'=>2]));
