<?php
interface X {} interface Y {} class A { public X&Y $v; } class B extends A { public X $v; } echo "x";
