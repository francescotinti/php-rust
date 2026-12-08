<?php
set_error_handler(function($no,$msg,$file,$line){ echo "[$line:$msg]"; return true; });
function k1(){
  return "5 apples" + 1;
}
function k2(){ $a=[1];
  return "$a";
}
function k3($u){
  return $u[5];
}
function k4(){
  return $undef;
}
function k5($o){
  return $o->nope;
}
function k6(){ $a=[1];
  return (string)$a;
}
function k7(){ $a=[1];
  $x = "$a"; return 1;
}
function k8(){
  return intdiv(1, 1) + "3 x";
}
function k9($a){
  return $a . "x";
}
function k10($a){
  if ($a == "1 x") {
    return 1 + "2 y";
  }
  return 0;
}
echo k1(), "\n";
echo k2(), "\n";
echo k3([1]), "\n";
echo k4(), "\n";
echo k5(new stdClass), "\n";
echo k6(), "\n";
echo k7(), "\n";
echo k8(), "\n";
echo k9([2]), "\n";
echo k10("1 x"), "\n";
$c = fn($a) => "$a";
echo $c([1]),
  "\n";
echo implode(',', array_map(function($a){
  return "$a";
}, [[1]])), "\n";
