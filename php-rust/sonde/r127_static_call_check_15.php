<?php
class P { function m() { return static::class; } function t() { return C::m(); } } class C extends P {} try { var_dump((new P)->t()); } catch (Error $e) { echo $e->getMessage(); } var_dump((new C)->t());
