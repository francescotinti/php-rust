<?php
enum E{case V;case W;} class A{public $p=E::V;const C=E::W;} $a=new A;var_dump($a,A::C,new A);$z=new stdClass;var_dump($z);
