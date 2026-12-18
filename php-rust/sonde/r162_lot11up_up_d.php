<?php
const K = +"-0.0"; class A { const C = +(-0.0); public $p = +1.5; } var_dump(K, A::C, (new A)->p); function f($a = +(-0.0)) { var_dump($a); } f();
