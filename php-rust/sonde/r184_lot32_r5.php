<?php
class A {} class B extends A {} try { call_user_func([new B, "parent::nope"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { call_user_func(["A", "parent::m"]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
