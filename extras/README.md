# Viaje Mais! - Portal de Notícias de Viagens e Turismo

Este é um sistema completo de portal de notícias focado em dicas, roteiros e relatos de viagens. Desenvolvido em PHP estruturado utilizando conceitos de programação web, autenticação de usuários, manipulação de sessões e banco de dados relacional com PDO.

## Tecnologias Utilizadas
PHP (Conexão PDO, Sessões, Upload de Arquivos)
MySQL (Banco de dados relacional)
HTML & CSS

## Estrutura de Pastas Principais
`imagens` - Pasta onde ficam armazenados os uploads de fotos das notícias.
`conexao.php` - Gerencia a conexão PDO com o MySQL.
`index.php` - Página inicial com o feed de notícias.
`dashboard.php` - Painel de controle do usuário logado.

## Como Rodar o Projeto Localmente

1.  Certifique-se de ter um ambiente local como XAMPP, WampServer ou Laragon instalado.
2.  Clone ou copie os arquivos do projeto para dentro da pasta padrão do seu servidor (ex: `htdocs` no XAMPP).
3.  Crie uma pasta chamada `imagens` na raiz do projeto (se ela já não existir).
4.  Abra o seu gerenciador de banco de dados (como o phpMyAdmin).
5.  Crie um banco de dados chamado `portal_viagens` ou simplesmente importe o arquivo `dump.sql` fornecido na raiz.
6.  Abra o arquivo `conexao.php` e ajuste as credenciais do banco (usuário e senha) caso a sua configuração local seja diferente da padrão (`root` e sem senha).
7.  Acesse no seu navegador: `http://localhost/portal-noticias/index.php`.

## Contas de Teste
Para testar, você pode utilizar a página `cadastro.php` para criar o seu próprio usuário diretamente pela interface do sistema.