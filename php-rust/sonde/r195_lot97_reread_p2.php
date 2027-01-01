<?php
class A{ private int $n=0;private int $u;} class B extends A{ function f(){ return $this->n; } function g(){return $this->u;}} $b=new B; try{ var_dump($b->f(),$b->g()); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($b->n);$b->n++;var_dump($b);
