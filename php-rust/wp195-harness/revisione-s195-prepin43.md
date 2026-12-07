# Revisione pre-pin S-195, quarantatreesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

16 sonde in `/private/tmp/claude-501/rev195as/` (717 righe, 464 etichette), fuzz in `fz*/` (1.260 file, 31.500 casi), 3 minimi in `min/`.
Cancello vs s192: `sonde-gate: 16 probes, 706 lines · equal to oracle: previous 224, candidate 503 · bites 16`. Per etichetta: 7 (1 silenzioso, 6 persi dietro un panic); in più un panic in `u1_shapes_fin.php` #23. Solo allineamento: `dg_echo.php:7`, `dg_none.php:40,46`, `u1_shapes_*.php:6,10`. `min/`: cancello 3, per etichetta 2 più il panic.
Zero morsi su buchi nominati (119 casi), segni/yield/return (120), framework (68), misti (32).

## Morsi (una radice, u1: i due conti concordano e sono entrambi sbagliati)

1. **PANICO nuovo, senza goto** — `min/u1_parked_continue_panic.php` #1–3; `u1_park.php` #1–4; `u1_shapes_fin.php` #23; fuzz senza goto: panic in 15 file su 400 (4 verificati con s192 che finisce).
   `try { foreach([1,2] as $v){ try { continue; } finally { throw new LogicException; } } } catch(LogicException $e){} finally {}`: oracle `(CF`; s192 `(CF(CFF` (sbagliato, finito); candidato `run.rs:3470 IterNext without iterator`, rc=255.
   Causa: `Op::ParkJump` lascia `pending_transfer` (vm/run.rs); l'eccezione del finally non lo cancella. `Vm::unwind` (vm/exceptions.rs) ora rilascia l'iteratore (above=around=1); il primo `EndFinally` successivo consuma il salto e rientra sull'`IterNext` senza iteratore.
2. **Risultato sbagliato in silenzio** — `min/u1_goto_below_break_finally.php`; `u1_agree.php` #1.
   `goto` fuori da un foreach, poi `foreach(E){ try { foreach(B){ try { break; } finally { throw; } } } catch {} }`: oracle/s192 `7C9`, candidato `7C2`.
   Causa: orfano SOTTO (goto) più iteratore di `$b` già liberato dal `break`: above=1 (l'esterno VIVO), around=1 ⇒ `unwind` toglie l'esterno.
3. Idem `min/u1_goto_from_catch.php` (ridotto dal fuzz): s192 giusto forse per coincidenza, non contato a parte.

## Azioni

1. `unwind`: atterrando su una regione, azzerare `pending_transfer` quando il bersaglio parcheggiato cade dentro la regione (o sempre sul catch).
2. Non fidarsi di `around` statico: escludere i cicli il cui iteratore è già stato liberato da un `break` parcheggiato.
3. Curare (o): `goto` fuori da un `foreach` rilasci l'iteratore; senza orfani sotto il morso 2 sparisce.
4. Denti dai minimi.

## Residui (candidato ≠ oracle, uguali su s192)

- Parcheggio superstite con `break`/`return`: finally rieseguito (`(CFF`) o `(R` al posto di `(CF` (`iso/pk_09…22`).
- Eccezione da `Iterator::next()` non catturata dal try del ciclo esterno; `current`/`valid`/`rewind`/`key` che lanciano: ciclo esterno troncato; `getIterator()` che lancia: Error «must be traversable».
- `continue 2` attraverso finally che lancia: `7Cy`; distruttore che lancia all'esaurimento: ciclo infinito.
- `Generator::throw()` in `dg_*.php` #7: «undefined method»; `Fiber::throw()` non supportato.
