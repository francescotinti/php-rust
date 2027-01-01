<?php
class A{private $p=1{get=>$this->p*2;}} class B extends A{function t(){$this->p=3;return $this->p;}} echo (new B)->t();
