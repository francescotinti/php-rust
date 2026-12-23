<?php
interface X{} interface Y{} class B implements X,Y{} function f(X&Y $a = null) { var_dump($a); } f(); f(new B); try { f(1); } catch (TypeError $e) { echo $e->getMessage(); }
