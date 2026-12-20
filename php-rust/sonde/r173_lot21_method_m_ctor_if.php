<?php
interface I { function __construct(); } class A implements I { function __construct() {} } class B extends A { protected function __construct() {} } echo "x";
