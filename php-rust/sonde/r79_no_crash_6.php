<?php
class W { function __destruct() { global $db; echo $db ? $db->name : "gone", "\n"; } } class Db { public $name = "db"; function __destruct() { echo "db closed\n"; } } $db = new Db; $w = new W;
