<?php
class B{function __get($n){return null;}} $a=new B; $a->x[]=2; $a->x['p']['q']=1; $r=&$a->x['z']; unset($a->x[0]); unset($a->x->k); foreach($a->x as &$v); echo 'k';
