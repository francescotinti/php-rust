<?php
class A{function foo(){}}
class B extends A{function t(){foreach(["self::foo","parent::foo",["static","foo"],["B","parent::foo"],[$this,"self::foo"],[$this,"A::foo"],"B::foo"] as $c){$this->h($c);echo "ok\n";}} function h(callable $c){}}
(new B)->t();
