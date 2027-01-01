<?php
class A{ private int $n=0 { get => $this->n + 1; } } class B extends A{ function f(){ return $this->n; } } $b=new B; try{ var_dump($b->f()); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump($b->n);
