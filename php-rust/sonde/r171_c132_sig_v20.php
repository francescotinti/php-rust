<?php
class S{function __toString(){return "";}} class A{function m(): Stringable{return new S;} function n(): string|Stringable{return "";}} class B extends A{function m(): S{return new S;} function n(): S{return new S;}} echo "ok";
