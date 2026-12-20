<?php
class P{} class C extends P{} class A{function m(): P{return new P;}} class B extends A{function m(): C{return new C;}} echo get_class((new B)->m());
