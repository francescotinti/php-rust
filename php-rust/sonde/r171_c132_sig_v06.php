<?php
class A{function m(int $a){}} class B extends A{function m(?int $a){}} class C extends B{function m(int|string|null $a = null){}} echo "ok";
