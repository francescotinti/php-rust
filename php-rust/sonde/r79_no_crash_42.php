<?php
class T { function __destruct() { exit(4); } } $t = new T; exit(2);
