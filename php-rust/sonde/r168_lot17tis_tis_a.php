<?php
class A { function __toString() { return 5; } } var_dump((string) new A); var_dump((new ReflectionMethod("A", "__toString"))->hasReturnType(), (string) (new ReflectionMethod("A", "__toString"))->getReturnType());
