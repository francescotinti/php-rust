<?php
trait T { function f(){ var_dump(__METHOD__, __FUNCTION__, __TRAIT__); } static function s(){ return __METHOD__; } function __get($n){ return __METHOD__; } } class M { use T { T::f as private g; } function h(){ $this->g(); } } (new M)->f(); (new M)->h(); var_dump(M::s(), (new M)->zz);
