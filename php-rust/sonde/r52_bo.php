<?php
$i=1; echo $i + $i++, "\n"; $i=1; echo $i . $i++, "\n"; $a=[1]; $i=0; echo $a[$i] + ($i = 5), "\n";
function f(){ $a=[]; return $u1 + (int)$a["nk"]; } f();
function g(){ $a=[]; return $u1 . $a["nk"]; } g();
function h2(){ $a=[]; return $u1 + $u2; } h2();
function h3(){ $a=[]; return [$u1, $a['k']]; } h3();
function h4(){ $a=[]; return $u1 + $a["nk"]; } h4();
function h5(){ $a=[]; return ($u1) + (int)$a["nk"]; } h5();
function h6(){ $a=[]; return $u1 == (int)$a["nk"]; } h6();
function h7(){ $a=[]; return $u1 ?: (int)$a["nk"]; } h7();
function h8(){ $a=[]; return -$u1 + (int)$a["nk"]; } h8();
function h9(){ $a=[]; return $u1 + $u2 + (int)$a["nk"] + $u3; } h9();
function h10(){ $a=[]; return strlen($u1 . (string)$a["nk"]); } h10();
function h11(){ $a=[]; return $u1 <=> (int)$a["nk"]; } h11();
function h12(){ $a=[]; return $u1 && (int)$a["nk"]; } h12();
function h13(){ $a=[]; return $u1 ?? (int)$a["nk"]; } h13();
function h14(){ $a=[]; $x = $u1 + (int)$a["nk"]; return $u1 % ((int)$a["nk"] + 1); } h14();
set_error_handler(function($n,$s,$f,$l){ static $k=0; echo "[h$l:$s]"; if ($k++ == 0) { $z = "3 x" + 1; echo $nov; } return true; });
function k1(){ return "5 apples" + 1; } echo k1(), "\n"; echo $uu, "|", k1(), "\n";
