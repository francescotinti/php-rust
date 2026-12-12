<?php
class D { function __destruct() { echo "quiet\n"; } } function f() { $d = new D; throw new Exception("body"); } try { f(); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
