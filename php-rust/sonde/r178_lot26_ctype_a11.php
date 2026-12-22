<?php
class P {} class Q extends P {}
class A { const P C = E::X; }
class B extends A { const Q C = E::X; }
echo "ok";
