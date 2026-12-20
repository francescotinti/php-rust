<?php
class A{function m(): self{return $this;} function n(self $x){}} class B extends A{function m(): self{return $this;} function n(parent $x){}} echo "ok";
