<?php
interface X{} interface Y{} class Z implements X, Y{} class A{function m(): (X&Y)|int{return 1;}} class B extends A{function m(): Z|int{return 1;}} class C extends A{function m(): int{return 1;}} echo "ok";
