<?php
class H{private $s=[1,2];public $p{&get=>$this->s;} public $o{get=>new ArrayObject([1,2]);} public $v{get=>[1,2];}} $h=new H;unset($h->p[0]);echo json_encode($h->p);unset($h->o[0]);try{unset($h->v[0]);}catch(Error $e){echo $e->getMessage();} try{unset($h->v['a']['b']);}catch(Error $e){echo $e->getMessage();}
