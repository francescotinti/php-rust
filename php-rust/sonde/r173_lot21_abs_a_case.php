<?php
interface I { function Foo(); } class B implements I { function foo() {} } abstract class A { abstract function Bar(); } class C extends A {} echo "x";
