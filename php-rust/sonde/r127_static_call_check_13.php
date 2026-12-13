<?php
class A { function __construct() { echo "ctor"; } } class B extends A { function __construct() { A::__construct(); parent::__construct(); } } new B; try { A::__construct(); } catch (Error $e) { echo $e->getMessage(); }
