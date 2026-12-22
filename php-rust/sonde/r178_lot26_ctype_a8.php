<?php
class A { private const int C = 1; }
class B extends A { const string C = "a"; }
echo "ok";
