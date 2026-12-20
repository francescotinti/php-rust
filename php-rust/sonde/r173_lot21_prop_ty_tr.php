<?php
trait T { public self $v; } class A { use T; } class B extends A { public A $v; } class C extends A { use T; } echo "x";
