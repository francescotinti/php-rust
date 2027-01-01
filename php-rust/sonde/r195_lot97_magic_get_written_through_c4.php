<?php
set_error_handler(function($n,$m){throw new ErrorException($m);});class A{function __get($n){return [];}} $a=new A;try{$a->x[]=1;}catch(Exception $e){echo $e->getMessage();}try{$r=&$a->x;}catch(Exception $e){echo $e->getMessage();}var_dump(isset($r));
