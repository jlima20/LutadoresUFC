# LutadoresUFC

Sistema web em PHP e MySQL para cadastrar, consultar, editar, excluir e pesquisar lutadores do UFC, além de exibir campeões, gráficos e relatórios em PDF.

## Tecnologias

- PHP
- MySQL / MariaDB
- HTML, CSS e JavaScript
- [FPDF](https://www.fpdf.org/) para geração de relatórios em PDF

## Como executar localmente com XAMPP

1. Instale e abra o XAMPP.
2. Inicie os módulos **Apache** e **MySQL**.
3. Copie a pasta `LutadoresUFC` para `C:\xampp\htdocs\`.
4. Acesse `http://localhost/phpmyadmin`.
5. Importe o arquivo `lutadores.sql` pela opção **Importar**. O script cria (se necessário) o banco `lutadores` e a tabela `lutadores`, incluindo registros de exemplo.
6. Confira a configuração em `conexao.php`. Por padrão, ela usa `localhost`, usuário `root`, senha vazia e banco `lutadores`, configuração comum em instalações locais do XAMPP. Se seu MySQL usar outras credenciais, ajuste esse arquivo.
7. Acesse `http://localhost/LutadoresUFC/`.

## Fotos enviadas

As imagens existentes ficam em `uploads/`. A aplicação também grava novas fotos nessa pasta; portanto, ela precisa ter permissão de escrita para o usuário que executa o Apache.

## Banco de dados

O arquivo `lutadores.sql` contém a estrutura e registros de exemplo de atletas públicos. Não coloque neste repositório cópias de bancos com dados pessoais de usuários ou clientes.

## Observação

Este repositório disponibiliza o código-fonte. O GitHub não executa PHP nem hospeda o banco MySQL. Para testar o sistema, execute-o em um ambiente com PHP e MySQL, como o XAMPP.
