---
paths:
  - "php-rust/wp*-harness/**"
description: Trappole delle misure di phpr (conti in istruzioni/cicli, rimisure, binari di braccio); si carica solo lavorando negli harness
---

# Misure di phpr (fase di velocità)

- Rimisura su un binario dello stash: `wp109-harness/pair109.sh` ha il canonico CABLATO (misurerebbe il pin in silenzio) ⇒ copia dichiarata
  con `PHPR=` esplicito e hash del binario letto dai file di gamba nel giudice (`wp194-harness/s194c-pair109-*.sh`).
- Conto in cicli/istruzioni: `/usr/bin/time -l <bin> <fixture>` (righe `instructions retired`, `cycles elapsed`), binari a rotazione
  (`wp194-harness/s194g-cicli.py`, forme `s194g-forme.sh`, bisezione per commit `s194f-bisezione.py`). Su una fixture piccola i cicli
  NON seguono le istruzioni (S-194: −19 istr. = −0,8 cicli) e lo stesso paio di binari oscilla di ore in ore: giudicare sui carichi interi.
  Conto WP a macchina condivisa: la prima gamba di ogni corsa è la più alta del suo binario ⇒ gamba di riscaldamento scartata,
  due giri a ordine specchiato, attesa di macchina ferma (5 letture calme, load <3, niente cargo/rustc): `wp195-harness/s195-catena-K.sh`.
- Binari da misurare su un percorso SENZA spazi (`/private/tmp/…`): il repo sta sotto «Extreme Pro» e `set -- $coppia` lo spezza
  (conto nullo senza errore); ogni conto verifica che la riga attesa esista. `/private/tmp/phpr-*` si cancella a fine sessione.
