<?php
class C{ public static $p=1; protected static $q=2; function f(){ return $this->q; } } $o=new C; echo @$o->p; $o->p=5; echo $o->p,"\n"; $o->p+=1; $o->p++; $n="p"; echo $o->$n,"\n"; var_dump(isset($o->p), $o->p ?? 0); $o->f(); class D{ public static $p; function __get($n){ return 1; } } $d=new D; echo $d->p,"\n";
