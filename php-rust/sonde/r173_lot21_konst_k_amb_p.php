<?php
class A { const X = 1; } interface I { const X = 2; } class B extends A implements I {} echo "x";
