<?php
interface X {} interface Y {} class L {} class A { public (X&Y)|L $v; } class B extends A { public (X&Y)|int $v; } echo "x";
