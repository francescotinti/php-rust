# Revisione pre-pin S-195, ventunesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

84 sonde in `/private/tmp/claude-501/rev195w/` (4.996 righe sorgente, 13.922 di uscita) più 2 minimi in `min/`; fuzz mio (firme × 1-3 spread × 8 vie). Nessun panico o timeout del candidato (s192 sì: `c_stub5`, `d_fz101/103`).
Cancello vs s192: `sonde-gate: 84 probes, 13922 lines · equal to oracle: previous 6366, candidate 11766 · bites 38` (vs s191: uguale). `min/`: `2 probes, 116 lines · previous 45, candidate 48 · bites 23`.
Dei 38: 27 delle due radici; 11 artefatti (4 `c_stub5` = panico di s192; 4 disallineamenti con candidato == s192; 3 residuo dichiarato «Deprecated della seconda conversione del pack»).
0 morsi su: (w1) 24 chiamabili × 34 forme; (w2) 300 chiamate a stub; (w3) bit stantio, ricorsione, generatori; (w4) pack tipizzati per riferimento, debole/stretto.

**Avvertenza**: in tutti i morsi il messaggio di s192 era già sbagliato; coincideva con l'oracle solo su righe secondarie (riga, traccia, `func_num_args`) o lanciava un altro errore. Nessun caso in cui s192 fosse giusto per intero.

## Morsi (2 radici)

1. **Nome dato due volte fra due spread non rilevato** — `min/m1_dup_spread_hole.php:2-24` («was right» ×18), `d_fz107/221/224/252/253`; «lost error» `d_fz236:46`, `d_fz246:204`, `d_fz231:11`, `e_fz308:170`.
   `F::s(...['b'=>1],...['b'=>2])` con `s($a,$b)`: oracle `Error: Named parameter $b overwrites previous argument` alla riga della chiamata; s192 «Argument #1 ($a) not passed» alla chiamata; candidato lo stesso messaggio ma alla riga del chiamato, con `s` e `[null,2]` in traccia. Uguale per metodo e `new`. Senza buco (`$f(...['a'=>null],...['a'=>'x'])`): s192 lanciava un TypeError per caso, il candidato restituisce un valore.
   Radice: `vm/run.rs` `Op::ArgsSpread` (insert che sovrascrive); stesso effetto osservato sulla via dinamica (`split_spread`, non letto). Solo `Op::CallSpread` diretto rileva. Dichiarato finora solo per il pack.

2. **Posizionale dopo un nome di uno spread precedente, via array di argomenti** — `min/m2_pos_after_named_method.php:4,9,14,19,24`, `d_fz242:81`, `d_fz243:199,201`.
   `(new F)->m(...['b'=>4],...[1,'zz'=>2])` con `m($a=9,$b=9,...$r)`: oracle `a=9, r={0:1,zz:2}`, `func_num_args` 3; s192 e candidato `a=1, r={zz:2}`; `func_num_args` s192 3 (per caso), candidato 2. Metodo, statico, `new`, `$o->$m`, `$c::s`.
   Radice: `vm/calls.rs::split_args_from_array_value` manda ogni chiave intera fra i posizionali, senza `POS_AFTER_NAMED` (funzioni dirette e dinamiche sono giuste).

## Azioni

1. `Op::ArgsSpread` e `split_spread`: chiave stringa già presente → «Named parameter $x overwrites previous argument» alla chiamata.
2. `split_args_from_array_value`: intero dopo una chiave stringa → `POS_AFTER_NAMED`.
3. Denti dai due minimi, poi in `sonde/`.
4. In alternativa, delibera: «giusto per caso» come residuo (precedente: giro 20).

## Residui (non passi indietro)

- Stub: `#[\Deprecated]` perso (`attributes` vuoto), «on line N» anche sotto `array_map`.
- `F::s(...['a'=>1,'b'=>1],...['b'=>2])` restituisce `[1,2]` (uguale su s192).
- Oracle in segfault su `$f(...['b'=>1],...[2,3])` con `debug_backtrace` (forma tolta).
