<?php
class C { const M = __METHOD__; const F = __FUNCTION__; const K = __CLASS__; function f(){ return [self::M, self::F, self::K, __METHOD__, __FUNCTION__]; } } var_dump((new C)->f());
