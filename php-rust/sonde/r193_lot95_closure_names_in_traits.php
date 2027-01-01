<?php
namespace N; trait T{ function a(){return function(){return __FUNCTION__;};} static function b(){return fn()=>fn()=>__FUNCTION__;} } class C{use T;} echo ((new C)->a())(),"\n",(C::b())()(),"\n"; class E{function a(){return function(){return __FUNCTION__;};}} echo ((new E)->a())(),"\n";
