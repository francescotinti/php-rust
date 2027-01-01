<?php
class T{private $a=[1,2];function __unset($n){echo 'U';}function __get($n){echo 'G';return $this->$n;}} $t=new T;unset($t->a[0]);unset($t->a);unset($t->zz['k']);var_dump($t);
