<?php
class A{} class B{} $f=function(A $a){}; try { array_map($f,[new B]); } catch (TypeError $e) { echo $e->getMessage(),"\n"; } try { $f(new B); } catch (TypeError $e) { echo $e->getMessage(),"\n"; } function g(A $a){} try { call_user_func("g", new B); } catch (TypeError $e) { echo $e->getMessage(); }
