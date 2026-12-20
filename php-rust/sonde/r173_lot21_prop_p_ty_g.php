<?php
class X {} class A { public self $v; } class B extends A { public A $v; } class C extends A { public self $v; } echo "x";
