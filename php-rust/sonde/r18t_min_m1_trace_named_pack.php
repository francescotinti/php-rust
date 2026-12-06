<?php
function bt(){$f=debug_backtrace()[1];return implode(',',array_map('json_encode',$f['args'])).'|'.count($f['args']);}
function v1(...$r){return bt();}
function v2($a,...$r){return bt();}
function v3(...$r){throw new Exception('e');}
class C{function m(...$r){return bt();} static function s(...$r){return bt();}}
echo "#1 ",v1(...['k'=>1,'j'=>null]),"\n";
echo "#2 ",v1(k:1),"\n";
echo "#3 ",v1(5,k:1),"\n";
echo "#4 ",v2(5,k:1),"\n";
echo "#5 ",v2(a:5,k:1),"\n";
echo "#6 ",call_user_func_array('v1',['k'=>1]),"\n";
echo "#7 ",call_user_func_array('v1',[3,'k'=>1]),"\n";
echo "#8 ",(new C)->m(k:1),"\n";
echo "#9 ",C::s(...['k'=>1]),"\n";
try{v3(k:1,j:2);}catch(Exception $e){echo "#10 ",implode(',',$e->getTrace()[0]['args']),"\n";}
$f='v1';echo "#11 ",$f(...['k'=>1]),"\n";
function v4(...$r){return func_num_args().'|'.count(func_get_args());}
echo "#12 ",v4(k:1),v4(1,k:1),"\n";
