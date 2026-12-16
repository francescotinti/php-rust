<?php
class C { function __construct(&$p) { $p = 9; } } $n = "cv"; new C($$n); var_dump($cv);
