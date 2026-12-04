<?php
class T { function __construct(public $v){} function __serialize(): array { $x=$this->v; return ['x'=>&$x]; } }
$a=[]; for($i=0;$i<200;$i++) $a[]=new T("v$i");
$s=serialize($a); echo substr_count($s,"R:")," ",strlen($s)," ",substr($s,0,86),"\n";
