<?php
class A { private function p() { return 1; } } try { A::p(); } catch (Error $e) { echo $e->getMessage(); }
