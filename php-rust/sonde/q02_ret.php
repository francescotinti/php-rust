<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{function a(): self|int {return "5";} function b(): ?self {return new stdClass;} function c(): self|string {return 5;} function d(): self|float {return 1;} function e(): self|bool {return 1;} static function g(): self|array|null {return 3;} function h(): int|self {return "7";} function i(): self|null {} }
t(fn()=>(new A)->a());t(fn()=>(new A)->b());t(fn()=>(new A)->c());t(fn()=>(new A)->d());t(fn()=>(new A)->e());t(fn()=>A::g());t(fn()=>(new A)->h());t(fn()=>(new A)->i());
interface I{function r(): self|int;} class X implements I{function r(): I|int {return "9";}} t(fn()=>(new X)->r());
enum E{case A; static function f(): self|int {return "3";}} t(fn()=>E::f());
