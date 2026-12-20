<?php
interface X{} interface Y{} class Z implements X, Y{} class A{function m(): X&Y{return new Z;} function n(Z $z){}} class B extends A{function m(): Z{return new Z;} function n(X&Y $z){}} echo "ok";
