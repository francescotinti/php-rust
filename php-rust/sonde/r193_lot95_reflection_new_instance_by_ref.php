<?php
class C{function __construct(&$a,$b,&...$r){$a="new";}} $r=new ReflectionClass('C'); $x='o'; $r->newInstance($x,1); echo $x,"\n"; $r->newInstanceArgs([$x,1,2]); $r->newInstanceArgs([&$x,1]); echo $x,"\n";
