<?php
trait T { public float $p = 1; } class C { use T; } var_dump((new C)->p);
