<?php
class A { const self C = E::X; }
class B extends A { const self C = E::X; }
echo "ok";
