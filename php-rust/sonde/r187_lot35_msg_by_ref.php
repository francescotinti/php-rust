<?php
class MyException extends Exception { public function __construct(&$msg) { $this->message =& $msg; } } $msg = "Message"; try { throw new MyException($msg); } catch (Exception $e) { echo $e->getMessage(), "\n"; } throw new MyException($msg);
