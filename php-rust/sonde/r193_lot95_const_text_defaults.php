<?php
namespace N; const Z=3; interface I{const A=1;} class D implements I{const B=2; function m($a=self::B+Z,$b=new \ArrayObject([1,'x'=>2]),$c=I::A.'q',$d=\PHP_INT_MAX,$e=[self::B=>['k'=>-Z]],$f=Z?:4,$g=null??self::A,$h=!Z){}} foreach((new \ReflectionMethod('N\D','m'))->getParameters() as $p) echo $p,"\n";
