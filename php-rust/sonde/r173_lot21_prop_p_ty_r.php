<?php
class P {} class A extends P { public parent $v; } class B extends A { public P $v; } class C extends A { public parent $v; } echo "x";
