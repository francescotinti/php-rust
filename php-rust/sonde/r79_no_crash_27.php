<?php
class T { function __destruct() { throw new Exception("x"); } } $t = new T; echo "e\n";
