<?php
class A{function m():Iterator{}}
class B extends A{function m():Generator{yield 1;}}
class C extends A{function m():Closure{}}
echo "ok";
