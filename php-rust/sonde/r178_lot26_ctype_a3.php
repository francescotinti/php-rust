<?php
class A { const int|string C = 1; }
class B extends A { const int C = 0; }
echo "ok";
