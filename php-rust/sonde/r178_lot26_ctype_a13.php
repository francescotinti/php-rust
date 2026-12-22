<?php
class A { const static C = E::X; }
class B extends A { const static C = E::X; }
echo "ok";
