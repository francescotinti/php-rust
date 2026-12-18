<?php
#[Attribute("1")] class B1 {} #[B1] class T1 {} try { (new ReflectionClass("T1"))->getAttributes()[0]->newInstance(); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
