<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ function r1():self|float{return 5;} function r2():static|float{return 5;} }
function r3():float|string{return 5;} function r4():float|bool{return 5;} function r5():?float{return 5;} function r6():float{return 5;}
function r7():float|string{return "5";} function r8():float|null{return null;} function r9():float|array{return 5;}
function r10():int|float{return 5;} function r11():float|string{return true;} function r12():string|bool{return 5;}
function r13():float|A{return PHP_INT_MAX;} function r14():float|string|null{return 7;}
$c=function():float|string{return 3;}; $a=fn():float|bool=>4;
t(fn()=>(new A)->r1()); t(fn()=>(new A)->r2()); t(fn()=>r3()); t(fn()=>r4()); t(fn()=>r5()); t(fn()=>r6()); t(fn()=>r7()); t(fn()=>r8());
t(fn()=>r9()); t(fn()=>r10()); t(fn()=>r11()); t(fn()=>r12()); t(fn()=>r13()); t(fn()=>r14()); t(fn()=>$c()); t(fn()=>$a());
