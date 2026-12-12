<?php
class D { function __destruct() { echo "D\n"; } } $d = new D; set_exception_handler(function ($e) { echo "H\n"; exit(4); }); throw new Exception("a");
