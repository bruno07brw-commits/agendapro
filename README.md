📅 Agenda PRO
1. Identificação do Aluno
Número de matrícula: 2509127
Nome completo: Bruno Henrique
2. Sobre o Projeto

O Agenda PRO é um sistema de gerenciamento de agendamentos desenvolvido com o objetivo de facilitar a organização e o controle de compromissos e horários. A aplicação permite cadastrar, visualizar, editar e excluir agendamentos de maneira simples e prática, proporcionando maior organização e eficiência no gerenciamento das atividades.

Funcionalidades Implementadas
Cadastro de agendamentos: permite registrar novos compromissos.
Visualização de agendamentos: possibilita consultar os compromissos cadastrados.
Edição de agendamentos: permite atualizar as informações dos compromissos.
Exclusão de agendamentos: possibilita remover registros cadastrados.
Gerenciamento de compromissos: facilita a organização e o controle dos agendamentos.
3. Tecnologias Utilizadas

O projeto foi desenvolvido utilizando as seguintes tecnologias:

PHP: linguagem de programação utilizada no desenvolvimento do sistema.
Laravel: framework utilizado para estruturar e gerenciar a aplicação.
HTML5: utilizado para estruturar as páginas.
CSS3: utilizado para estilizar e organizar a interface.
JavaScript: utilizado para adicionar interatividade.
MySQL: banco de dados utilizado para armazenar as informações.
4. Como Executar o Projeto

Para executar o Agenda PRO em ambiente local, siga os passos abaixo:

Pré-requisitos
PHP instalado.
Composer instalado.
MySQL instalado e configurado.
Laravel configurado no ambiente.
Passo a passo

1. Clone o repositório:

bash
git clone LINK_DO_REPOSITORIO


2. Acesse a pasta do projeto:

bash
cd agenda-pro


3. Instale as dependências:

bash
composer install


4. Configure o arquivo de ambiente:

bash
cp .env.example .env


5. Gere a chave da aplicação:

bash
php artisan key:generate


6. Configure o banco de dados:

Abra o arquivo .env e informe os dados de conexão com o MySQL.

7. Execute as migrações do banco de dados:

bash
php artisan migrate


8. Inicie o servidor local:

bash
php artisan serve


9. Acesse o sistema pelo navegador:

http://127.0.0.1:8000

5. Considerações Finais

O Agenda PRO foi desenvolvido para oferecer uma solução prática e eficiente para o gerenciamento de compromissos. O projeto permitiu aplicar conhecimentos de desenvolvimento web, integração com banco de dados e utilização do framework Laravel.