<?php
class S{function __toString(){throw new Exception("ts");}}
class P{public float|string $fs="a";}
$o=new P;$o->fs=5;var_dump($o->fs);$o->fs=new S;
