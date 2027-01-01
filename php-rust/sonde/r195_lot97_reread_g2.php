<?php
ini_set("log_errors","0");
class L{ public int $i; private $d='7'; function __construct(){ unset($this->i); } function &__get($n){ return $this->d; } } $l=new L; $r=&$l->i; var_dump($r,$l);$r='abc';var_dump($l->i);
