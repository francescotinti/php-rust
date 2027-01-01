<?php
class T{} $t=new T;unset($t->b->c);unset($t->d['x']);unset($t->e);var_dump($t);class F{private $p=[1];} $f=new F;try{unset($f->p[0]);}catch(Error $e){echo $e->getMessage();} var_dump($f);
