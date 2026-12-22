<?php
class A{function m():X{}}
if(true){class B extends A{function m():Y{}}}
class X{}
class Y extends X{}
echo "ok";
