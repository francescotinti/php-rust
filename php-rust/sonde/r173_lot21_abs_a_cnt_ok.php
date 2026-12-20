<?php
interface I { function f(); } abstract class A implements I {} class B extends A { function f() {} } trait T { function g() {} } abstract class C { abstract function g(); } class D extends C { use T; } echo "x";
