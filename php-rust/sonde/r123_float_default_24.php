<?php
abstract class A { public float $p = 10; } class C extends A {} var_dump((new C)->p);
