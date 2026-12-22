<?php
$b=new B; echo "ok";
class A{function m():Traversable{}}
class B extends A{function m():Generator{yield 1;}}
