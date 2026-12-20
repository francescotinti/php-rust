<?php
interface I { function f(); } abstract class A implements I { abstract function f(); } class B extends A {} echo "x";
