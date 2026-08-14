PROJETO FINAL - WEBSITE DE E-COMMERCE
=========================================

TECNOLOGIAS UTILIZADAS
- HTML5, CSS3, Bootstrap 5
- JavaScript + jQuery (AJAX para o carrinho de compras)
- PHP (PDO, orientado a segurança: prepared statements, password_hash, tokens CSRF)
- MySQL

INSTALAÇÃO (XAMPP)
1. Copiar a pasta "ecommerce_dicathlon" para a pasta htdocs do XAMPP.
2. Iniciar o Apache e o MySQL no painel de controlo do XAMPP.
3. Abrir o phpMyAdmin (http://localhost/phpmyadmin).
4. Criar uma nova base de dados chamada "ecommerce_db" (ou importar diretamente,
   o script já cria a base de dados).
5. Importar o ficheiro database/ecommerce_db.sql através do phpMyAdmin
   (separador Importar).
6. Confirmar em config/db.php que o utilizador é "root" e a password é vazia
   (configuração padrão do XAMPP). Alterar se necessário.
7. Aceder a http://localhost/ecommerce_dicathlon/index.php no browser.

CREDENCIAIS DE ADMINISTRADOR
Email:    admin@lojaonline.pt
Password: Admin123

Após o login com esta conta, o utilizador é redirecionado automaticamente
para a área de administração (admin/dashboard.php). Um cliente comum
pode ser criado através do formulário de registo público.

ESTRUTURA DE PASTAS
/config           -> ligação à base de dados
/includes         -> funções auxiliares, header e footer da área pública
/assets           -> CSS, JS (jQuery) e imagens
/admin            -> área administrativa (produtos, categorias, encomendas, utilizadores)
/database         -> script SQL com a estrutura e dados de exemplo
*.php (raiz)      -> páginas da área pública (catálogo, carrinho, checkout, perfil)
TESTES.txt        -> testes funcionais manuais documentados

FUNCIONALIDADES IMPLEMENTADAS
Área pública:
- Registo e login de utilizadores com gestão de sessões e password_hash
- Catálogo de produtos com listagem por categoria e pesquisa
- Página de detalhe de produto com produtos relacionados
- Carrinho de compras (adicionar, remover, atualizar quantidades) via AJAX
- Checkout com formulário de dados de envio e validação
- Histórico de encomendas e perfil editável do utilizador

Área administrativa:
- Autenticação de administrador (mesma página de login, com redireção por tipo de utilizador)
- Dashboard com estatísticas de vendas e produtos mais vendidos
- CRUD completo de produtos (com upload de imagem)
- CRUD completo de categorias
- Consulta e atualização do estado das encomendas
- Listagem de utilizadores registados

SEGURANÇA
- Passwords guardadas com password_hash/password_verify (bcrypt)
- Proteção contra SQL Injection (PDO com prepared statements)
- Proteção contra XSS (htmlspecialchars em todos os outputs)
- Tokens CSRF em todos os formulários POST
- Separação de sessões e verificação de tipo de utilizador (cliente/admin)
