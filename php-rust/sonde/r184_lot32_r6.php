<?php
class A { private function p(){ return "p"; } protected function q(){ return "q"; } } class B extends A {} try { call_user_func([new B, "parent::p"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { call_user_func([new B, "parent::q"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
