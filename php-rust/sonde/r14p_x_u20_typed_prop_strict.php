<?php declare(strict_types=1);
class P{public float|string $fs="a"; public float $hk=0.0 {set(float $v){$this->hk=$v;}}}
$o=new P;$o->fs=5;var_dump($o->fs);$r=&$o->fs;$o->fs=6;
