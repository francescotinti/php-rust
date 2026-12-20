<?php
interface I { final const X = 1; } class A implements I {} class B extends A { const X = 2; } echo "x";
