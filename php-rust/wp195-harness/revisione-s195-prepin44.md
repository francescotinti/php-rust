# Revisione pre-pin S-195, quarantaquattresimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195at/` (486 righe, 348 etichette); fuzz nuovo `gen/fz44.py`: ~3.500 file, ~90.000 etichette; minimi in `min/`.
Cancello vs s192: `sonde-gate: 14 probes, 354 lines · equal to oracle: previous 115, candidate 306 · bites 5`. Per etichetta (lblblock): 5, stessi casi, nessuno di allineamento.
Zero morsi su buchi nominati (30), segni/@ (25), yield/return di variabile (22), Deprecated (20), framework (53), misti (26). Fuzz: nessun panic né stallo nuovo.

## Morso (una radice, piccola: v1)

1. **Ordine dei distruttori su `goto` fuori da ≥2 foreach** — `min/goto_two_iters_order.php` #1,#2,#5; `p13_goto_dtor_order.php` #1,#2,#3,#10,#11.
   `foreach(new DI('1')){ foreach(new DI('2')){ goto L; } } L: return;`: oracle/s192 `~2~1`, candidato `~1~2`.
   Causa: `resolve_gotos` (compile/mod.rs) emette `IterPop` consecutivi senza sweep in mezzo; `gc_sweep_body` (vm/mod.rs) distrugge in ordine di nota di NASCITA (FIFO), non di rilascio. Stesso difetto già su `break 2` (s192 e candidato `~1~2`, #5). s192 era giusto solo perché perdeva gli iteratori fino all'uscita (con codice dopo l'etichetta sbaglia: #4).

## Residui (candidato ≠ oracle, s192 pure sbagliato)

- **Eccezione inghiottita in silenzio (v6, il più serio)** — `min/return_in_finally_voided_loses_exception.php`, `p14` #1–3,#5,#8, 4 casi del fuzz ridotti in `min/red_*.php`. `try { throw A; } finally { try { try { return 'R'; } finally { throw B; } } catch(B){} }`: oracle rilancia A; candidato esce normalmente (in un ciclo: prosegue, `FfCzFfCz|E`); s192 ritorna `R`. Causa: `Vm::park` (vm/exceptions.rs) svuota TUTTE le eccezioni parcheggiate già al `ParkReturn`, prima di sapere se il return arriva in fondo.
- Distruttore che lancia al rilascio dell'iteratore (`min/iterpop_dtor_throws.php`): con `continue 2` l'eccezione affiora dopo il salto (finally esterno saltato, #4; ciclo troncato, #3); in `unwind` scavalca i catch (#9).
- Generatore abbandonato mentre è sospeso dentro un `foreach` su oggetto: distruttore dell'iteratore mai eseguito (32 casi, uguale su s192; famiglia n).
- `yield $k => $u`: avvisi in ordine inverso; `yield $u` senza try nella funzione: avviso a fine generatore.
- **Panic preesistente** (s192 e candidato): tre `switch` annidati a top-level, `min/tlp_e3.php`, run.rs:1683 StoreSlot fuori indice.

## Azioni

1. Sweep (o distruzione diretta) dopo ogni `IterPop` di una sequenza: cura goto e `break N` insieme.
2. `park`: non scartare le eccezioni al `ParkReturn`; scartarle in `EndFinally` quando il trasferimento prelevato è marcato dopo l'eccezione.
3. Denti dai due minimi; `p13`/`p14` in `sonde/`.
