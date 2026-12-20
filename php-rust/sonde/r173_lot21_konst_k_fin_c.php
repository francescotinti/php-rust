<?php
class A { final const X = 1; } class M extends A {} class B extends M { const X = 2; } echo "x";
