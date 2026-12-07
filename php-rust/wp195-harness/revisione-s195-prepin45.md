# Revisione pre-pin S-195, quarantacinquesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

12 sonde in `/private/tmp/claude-501/rev195au/` (394 righe, 264 etichette); fuzz: `fz44.py` semi nuovi 470000–470004 (5 famiglie) e `gen/fz45.py` (locali con distruttore, eccezioni con distruttore, chiamati che lanciano; semi 480000–480003): 1.440 file, 37.440 etichette, **0 morsi**. Minimi in `min/`.
Cancello vs s192: `sonde-gate: 12 probes, 281 lines · equal to oracle: previous 38, candidate 174 · bites 11` (p05:15 «new error» è solo allineamento). Per etichetta: 10.
x1 (Sweep nei goto/stub, p03/p10) e x2 (parcheggi a più profondità, p04): zero morsi.

## Morsi (due radici, stessa famiglia: spazzata sincrona mentre un locale Rust tiene il valore)

1. **x3 — distruttore dei temporanei perso fino allo shutdown** — `min/unwind_sweep_loses_temp_dtor.php` #1–3,#6,#10–12,#14; `p05` #14 (#7,#10,#20 conseguenze: lock mai rilasciati), `p06` #9.
   `try { foreach([1,2] as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a';` — oracle `~tCa`, s192 `C~ta` (in p05/p06 identico all'oracle), candidato `Ca` e `~t` solo a fine script.
   Causa: `Vm::unwind` (vm/exceptions.rs): `partial` (la pila degli operandi tolta al frame) è ancora viva quando parte `gc_sweep_impl(None, true)`; la spazzata vede rc>0, consuma le note, poi `partial` cade senza nota. Basta un `foreach` (anche su array) attorno.
2. **Bind rifiutato con gestore utente: distruttore di `$newThis` rimandato** — `min/bind_refused_dtor2.php` #1–6; `p09` #10,#11,#12,#15,#19.
   `$c=static function(){}; $c->bindTo(new D('1'));` con `set_error_handler`: oracle/s192 `[W]~1`, candidato `[W]` e `~1` dopo il ritorno della funzione; anche `->call()` e `Closure::bind`.
   Causa: `reject_static_bind` (vm/calls.rs) fa `flush_diags` mentre il chiamante (`closure_instance_method`/bind) tiene `new_this`: la spazzata al ritorno del gestore consuma la nota, poi `return Ok(Zval::Null)` lo lascia cadere senza nota.

## Residui (candidato ≠ oracle, s192 pure sbagliato)

- Ordine: locale del chiamato distrutto DOPO l'iteratore (`~i~L`, oracle `~L~i`, p01 #10); a livello di script interno-prima (`~i~o`, p08 #7,#12) e `continue 2` con `finally` esterno `FG~i` (p08 #4); `yield from` e elementi d'array (p02 #10,#19).
- Gestore che lancia dentro un distruttore eseguito dalla spazzata di unwind: l'eccezione esce dopo il catch (p02 #13).
- Generatore abbandonato dall'eccezione: locale mai distrutto, `finally` non eseguito (p02 #20,#21; famiglia n).
- `Generator::throw()` inesistente (s192 uguale).

## Azioni

1. `unwind`: annotare e RILASCIARE `partial` (`drop`) prima della spazzata sincrona.
2. `reject_static_bind`: `gc_note` di `new_this` dopo il flush (o nei tre chiamanti prima del `return Ok(Null)`).
3. Cercare lo stesso schema negli altri punti di consegna.
4. Denti dai due minimi; fuzz con temporanei distruttibili nell'istruzione che lancia.
