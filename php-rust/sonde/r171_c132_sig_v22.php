<?php
class A{function m(): callable{return fn()=>1;} function n(Closure $c){}} class B extends A{function m(): Closure{return fn()=>1;} function n(callable $c){}} echo "ok";
