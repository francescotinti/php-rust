# Revisione pre-pin S-195, quarantunesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

202 sonde in `/private/tmp/claude-501/rev195aq/` (19.668 righe sorgente, 24.917 di uscita, 8.634 casi etichettati), 5 minimi in `min/`.
Cancello vs s192: `sonde-gate: 202 probes, 24917 lines · equal to oracle: previous 7976, candidate 15426 · bites 197`. Per etichetta (`lblblock.py`): 146 morsi veri, tre radici; il resto dei 197 è allineamento. `min/`: cancello 27, per etichetta 25.
0 morsi su: `return` × operandi × involucri × gestori (2.160 casi), buchi nominati/generatori corti (269), spazzata framework (57).

## Morsi

1. **PANICO (s1/q1)** — `min/s1_stale_mark_panic.php`; `sz_echo_8.php` #33–38.
   `try { @tn(null, 1.5, $o->np); } catch(TypeError $e){}`, poi una qualsiasi funzione con try: oracle/s192 `ok`; candidato `panicked at vm/diag_points.rs:45 — split index (is 1) should be <= len (is 0)`, rc=255.
   Radice: `vm/exceptions.rs` (srotolamento fuori da `@`: `self.diags.truncate(outer)`) non pota `diag_line_marks`; il marchio DIAG_CALLEE orfano dà a `diag_point` un `own` oltre la coda → `flush_at_caller` → `with_diags_held` → `split_off`.
2. **Riga sbagliata da marchio orfano (p4)** — `min/s1_stale_mark_line.php` #2; `sz_false_4` #5, `sz_none_0` #22, `sz_none_2` #36.
   `try { @tt($u); } catch(TypeError $e){}` e, righe dopo, `$o->np`: oracle/s192 «on line 8», candidato «on line 4». Stessa radice (marchio morbido orfano riusato dall'indice 0).
3. **s3 — `yield $u`: l'avviso non è più del generatore** — `min/s3_yield_plain_var_frame.php` (27 casi), `s3_yield_throw.php` #28; `gen_{echo,false,log}_w{2,3,4}.php` (135 casi), `fz_false_g3` #24.
   Gestore con `debug_backtrace`: oracle e s192 (generatori con finally) `@3/g1`; candidato `@3/d3` (il riesumatore). Il candidato del giro 40 (W46r) dava 42/54 uguali all'oracle, questo 0/54, s192 21/54.
   Radice: `compile/expr.rs` `ExprKind::Yield`: `if plain { self.diag_point(); }` PRIMA dell'operando; ZEND_YIELD legge la variabile nel frame del generatore (cambia solo che l'eccezione chiude il generatore).

## Azioni

1. Potare `diag_line_marks` (`retain(i < outer)`) nei due troncamenti di `@` (`exceptions.rs`, `run.rs` SilenceEnd); `with_diags_held`: `k0.min(len)`.
2. `yield`: Nop DOPO il valore per ogni operando (forma del giro 40); s3 solo per `return`.
3. Denti dai cinque minimi; matrice `@` × eccezione × diagnostica pendente prima del prossimo giro.

## Residui

- `try { return $u; } finally {…}` con gestore che lancia: Zend legge prima (QM_ASSIGN: finally eseguito, catch interno raggiunto); candidato come s192.
- `return $u`: frame del gestore = chiamante (oracle: la funzione); come s192.
- `yield $u` con gestore che lancia: generatore non chiuso (`valid()=true`, riprende); come s192 salvo #28.
- `yield from [$n]` in try/finally: riga del riesumatore (residuo a; `gen_none_w*` #63).
