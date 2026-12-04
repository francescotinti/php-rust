<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{function a(): A|int {return "5";} function b(): ?A {return new stdClass;} function c(): A|string {return 5;} function d(): A|float {return 1;} function e(): A|bool {return 1;} static function g(): A|array|null {return 3;} function h(): int|A {return "7";} function i(): A|null {} }
t(fn()=>(new A)->a());t(fn()=>(new A)->b());t(fn()=>(new A)->c());t(fn()=>(new A)->d());t(fn()=>(new A)->e());t(fn()=>A::g());t(fn()=>(new A)->h());t(fn()=>(new A)->i());
interface I{function r(): A|int;} class X implements I{function r(): I|int {return "9";}} t(fn()=>(new X)->r());
enum E{case A; static function f(): A|int {return "3";}} t(fn()=>E::f());
