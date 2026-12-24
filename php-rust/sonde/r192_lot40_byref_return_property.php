<?php
class P { public $a=[1]; static $s=2; function &m(){ return $this->a; } static function &n(){ return self::$s; } } $p=new P; $r=&$p->m(); $r[]=2; var_dump($p->a); $q=P::n(); var_dump($q); function &w(){ static $o; $o ??= new P; return $o->a; } $z=&w(); $z[]=9; var_dump(w());
