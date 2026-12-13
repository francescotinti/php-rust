<?php
class P { function m() { return static::class; } } class C extends P {} class D extends P { function t() { return C::m(); } } try { var_dump((new D)->t()); } catch (Error $e) { echo $e->getMessage(); }
