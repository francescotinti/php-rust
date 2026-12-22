<?php
class A{function m():?object{}}
class B extends A{function m():?Closure{}}
$b=new B; echo "ok";
