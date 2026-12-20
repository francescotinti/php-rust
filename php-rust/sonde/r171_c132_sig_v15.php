<?php
interface I{function m(int $a): ?I;} abstract class A implements I{} class B extends A{function m(int|float $a): B{return $this;}} echo "ok";
