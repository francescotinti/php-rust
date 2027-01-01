<?php
ini_set("log_errors","0");
class A{private $d=[];function &__get($n){return $this->d[$n];}function __set($n,$v){echo 'S';$this->d[$n]=$v;}} $a=new A;$a->x['a']=1;$a->y->z??=5;
