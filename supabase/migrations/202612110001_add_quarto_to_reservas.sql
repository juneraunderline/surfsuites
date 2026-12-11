alter table public.reservas
  add column if not exists quarto text null
  check (quarto is null or char_length(quarto) <= 80);
