<?php
class A { function m(int ...$a) { return array_sum($a); } } try { A::m(...[1, 2]); } catch (Error $e) { echo $e->getMessage(); } try { A::m(x: 1); } catch (Error $e) { echo $e->getMessage(); }
