<?php
class SF extends SplFixedArray{public $p=1;protected $q=2;private $r=3;} $s=new SF(1); $s->d=5; var_dump(json_encode(array_map("bin2hex", array_map("strval", array_keys((array)$s)))), count((array)$s)); $f=new SplFixedArray(1); $f[0]=[1]; foreach((array)$f as $k=>$v) var_dump($k,$v); $x=(array)$f; $x[0]=9; var_dump($f[0]); settype($f,'array'); var_dump($f);
