# Revisione pre-pin S-195, quarantaduesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

41 sonde in `/private/tmp/claude-501/rev195ar/` (3.485 righe, 2.246 etichette), 250 isolate in `iso/`, fuzz di cicli/try/finally in `fz/` (260 file, 10.660 casi), 3 minimi in `min/`.
Cancello vs s192: `sonde-gate: 41 probes, 4759 lines · equal to oracle: previous 1213, candidate 2888 · bites 33`. Per etichetta: 10 morsi veri (tutti `t3_leak.php`); i 23 in `t2_*` sono allineamento (`t2_throw.php:109`: vedi residui). `min/`: cancello 8, per etichetta 6. `iso/`: 0. Fuzz: 1 morso (panic).
Zero morsi su t1 (576), t2 (1.188), buchi nominati, framework.

## Morsi (una radice, t3)

1. **Risultato sbagliato in silenzio** — `min/t3_goto_leak.php` #1–2; `t3_leak.php` #1, #2, #12.
   `foreach([1,2] as $a){ goto out; } out: foreach([7,8,9] as $v){ try { if($v==8) thr(); $o.=$v; } catch(LogicException $e){ $o.='C'; } }`: oracle/s192 `7C9`, candidato `7C2`.
2. **Idem, break/continue attraverso un finally** — `min/t3_parked_break_leak.php` #1–3; `t3_leak.php` #7, #10, #13, #15, #21–23.
   `try { break; } finally { foreach(['x'] as $r){ try {…} finally {…} } }`, poi lo stesso ciclo: `fg7C9` → `fg7C`.
3. **PANICO** — `min/t3_leaked_iter_panic.php` (da `fz/fz_106.php` #17): oracle/s192 `LogicException:e42`; candidato `run.rs:3472 IterNext on a by-reference iterator`, rc=255.

Radice: `vm/exceptions.rs` `unwind` tronca `frame.iters` alla profondità ASSOLUTA `ExcRegion::iters` (`compile/assign.rs` `try_stmt`, conto statico). Ma la pila può già avere un iteratore perso, innocuo su s192: `StmtKind::Goto` (`compile/mod.rs`) emette solo `Jump`; e un salto parcheggiato è consumato dall'`EndFinally` annidato dentro il `foreach` del finally (dedotto: il ciclo del finally fa un solo giro). L'atterraggio toglie allora l'iteratore VIVO e il ciclo prosegue su quello perso.

## Azioni

1. `goto` che esce da un `foreach`: rilasciare gli iteratori dei cicli lasciati.
2. `EndFinally` annidato non deve consumare il salto parcheggiato dal finally esterno.
3. `unwind`: profondità registrata a run-time all'ingresso del `try`, non conto statico.
4. Denti dai tre minimi; fuzz con `goto`/`break N` attraverso finally.

## Residui (candidato ≠ oracle, non passi indietro)

- `iterator_to_array` su generatore con locale distruttibile e gestore che lancia: panic a fine script «a non-baseline Ret has a caller» anche su s192 isolato (in `t2_throw.php` lo schiva per caso).
- `break/continue N` attraverso finally con try annidato: ciclo infinito o panic (`iso/t3m4_05/09/11`), uguali su s192; 233 casi del fuzz sbagliati su entrambi.
- Generatore rilasciato a metà: `finally` non eseguito.
- t2: sotto `yield from` il gestore che lancia non raggiunge il catch del delegato; generatori senza try come s192.
