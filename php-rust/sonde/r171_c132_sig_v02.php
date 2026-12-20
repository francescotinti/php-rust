<?php
class P{} class C extends P{} class A{function m(C $x){}} class B extends A{function m(P $x){}} echo "ok";
