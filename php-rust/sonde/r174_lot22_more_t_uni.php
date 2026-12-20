<?php
class X {} class A { public X|B $v; } class B extends A { public X|A $v; } echo "x";
