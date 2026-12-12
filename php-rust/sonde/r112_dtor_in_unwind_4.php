<?php
class D { function __destruct() { throw new Exception("dtor"); } } try { $d = new D; unset($d); echo "no\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
