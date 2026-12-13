<?php
class A { function __invoke() { return 1; } function __toString() { return "s"; } } try { A::__invoke(); } catch (Error $e) { echo $e->getMessage(); } try { A::__toString(); } catch (Error $e) { echo $e->getMessage(); }
