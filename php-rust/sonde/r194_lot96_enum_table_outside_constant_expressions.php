<?php
enum E:int { case A=1; case B=X1; } const X1=1; class K { const C=E::A; public $p=E::A; static $s=E::B; } const GC=E::B; var_dump(K::C,(new K)->p,K::$s,GC); function f(E $e=E::B){ return $e->name; } var_dump(f()); try{ E::A; }catch(Error $e){ echo $e->getMessage(),"\n"; } function g($x=1){ return E::A; } try{ g(); }catch(Error $e){ echo $e->getMessage(),"\n"; }
