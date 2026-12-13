<?php
class P { public float $p = 1; } class C extends P { public float $p = 2; } var_dump((new C)->p);
