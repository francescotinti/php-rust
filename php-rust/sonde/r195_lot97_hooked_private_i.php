<?php
class A{private $p{get=>'A'.$this->q();} function q(){return 'q';} function t(){return $this->p;}} class B extends A{public $p{get=>'B'.$this->t();}} echo (new B)->p;
