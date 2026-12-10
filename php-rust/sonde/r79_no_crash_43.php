<?php
class T { function __destruct() { echo "d\n"; } } $t = new T; throw new Exception("m");
