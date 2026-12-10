<?php
class T { function __destruct() { echo "d\n"; } } $t = new T; exit(7);
