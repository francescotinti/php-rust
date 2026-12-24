<?php
class K { const F=1; static function f(){ return eval("return self::F + 1;"); } function g(){ return eval("return [self::class, static::class];"); } } class L extends K {} var_dump(K::f(), (new L)->g()); try { eval("return self::F;"); } catch (Error $e) { echo $e->getMessage(); }
