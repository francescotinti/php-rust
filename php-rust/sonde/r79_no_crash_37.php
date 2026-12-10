<?php
class T { function __destruct() { try { throw new Exception("x"); } catch (Exception $e) { echo "caught\n"; } } } $t = new T; $u = new T; $u->s = $u;
