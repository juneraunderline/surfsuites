# Surf Suítes — versão PHP + MySQL

Esta é uma reconstrução independente. Ela não altera o site React/Supabase/Vercel que continua na branch `main`.

## Requisitos
- PHP 8.1+ (recomendado PHP 8.3) com extensões PDO e PDO_MySQL
- MySQL 8+ ou MariaDB 10.5+
- HTTPS habilitado no domínio

## Instalação na hospedagem
1. Crie um banco MySQL e um usuário no painel da hospedagem.
2. Importe `schema.sql` pelo phpMyAdmin.
3. Copie o conteúdo desta pasta para uma pasta separada no servidor (por exemplo `public_html/novo`). Não substitua os arquivos do site atual.
4. Copie `config.example.php` para `config.php` e preencha host, nome, usuário e senha do banco.
5. Acesse `/setup.php`, crie o administrador com o e-mail configurado (padrão: junior.lopes@yahoo.com) e senha forte.
6. Apague `setup.php` do servidor depois de criar o administrador.
7. Entre em `/login.php`.

## O que está nesta primeira base
- Site público responsivo com informações e formulário de reserva
- Validação de datas e limite de 8 pessoas incluindo crianças
- Registro das idades das crianças
- Login seguro com hash de senha, sessão regenerada e proteção CSRF
- Banco MySQL com tabelas de usuários, reservas e vídeos
- Área inicial preparada para expansão administrativa

## Próximas entregas
A tela administrativa completa (gestão de reservas, usuários, vídeos e notificações push), importação dos dados e equivalência visual detalhada precisam ser concluídas e testadas antes da troca do site. Não aponte o domínio principal para esta versão enquanto isso não estiver validado.
