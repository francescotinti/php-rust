<?php
class A { final const X = 1; } trait T { const X = 1; } class B extends A { use T; } echo "x";
