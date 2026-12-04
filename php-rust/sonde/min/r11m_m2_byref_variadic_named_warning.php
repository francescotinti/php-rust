<?php
// Only the presence of the warning is printed: s192 words it with "($r)", the oracle without.
set_error_handler(function($n,$s){echo "W$n:",(int)str_contains($s,'must be passed by reference')," ";return true;});
function frv($a,&...$r){return count($r);}
class V{ function m(&...$r){return count($r);} static function s($a,&...$r){return count($r);} }
$x=1;
echo "#1 ",call_user_func_array('frv',['a'=>0,'n'=>$x]),"\n";
echo "#2 ",call_user_func_array([new V,'m'],['n'=>$x]),"\n";
echo "#3 ",call_user_func_array(fn(&...$r)=>count($r),['n'=>$x]),"\n";
echo "#4 ",call_user_func_array('V::s',[0,'n'=>$x,'m'=>$x]),"\n";
