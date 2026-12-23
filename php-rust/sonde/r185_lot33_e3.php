<?php
interface X{} interface Y{} class B implements X,Y{} class A implements X {} class T { public X&Y $p; } $t = new T; $t->p = new B; $r = &$t->p; try { $r = new A; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $r = new B; var_dump($t);
