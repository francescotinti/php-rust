<?php
class A{private $p{get=>static::class.self::class;} function t(){return $this->p;}} class B extends A{public $p{get=>static::class.self::class;}} echo (new B)->t(),(new B)->p;
