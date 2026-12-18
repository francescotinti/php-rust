<?php
#[Attribute(not_flags: Attribute::TARGET_CLASS)] class MyAttribute {} #[MyAttribute] function test() {} try { (new ReflectionFunction("test"))->getAttributes()[0]->newInstance(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
