# Roteiro de Apresentação — TaskFlow
# Duração total estimada: 9–11 minutos

Legenda:
  [CÂMERA]  = apareça com seu rosto na câmera
  [TELA]    = mostre a tela / terminal / navegador
  (faça X)  = instrução de ação — não falar em voz alta

---

## PARTE 1 — INTRODUÇÃO  (≈1 min)

[CÂMERA — apareça com rosto]

"Olá! Meu nome é Matheus, e nesse vídeo vou apresentar o Trabalho 1 da disciplina
de DevOps: a conteinerização de uma aplicação web CRUD."

"A empresa fictícia que eu criei se chama **TaskFlow** — um sistema de gerenciamento
de tarefas para pequenas e médias empresas. O domínio da empresa é **taskflow.test**."

"A aplicação é feita em PHP com banco de dados MySQL, tudo rodando em contêineres
Docker. E como diferencial, implementei um sistema de monitoramento em tempo real
usando **Prometheus** e **Grafana**, que exibe métricas dos contêineres e do banco
de dados."

"Então vamos lá!"

---

## PARTE 2 — ESTRUTURA DO PROJETO  (≈1 min)

[TELA — abra o terminal na pasta do projeto]

"Primeiro vou mostrar como o projeto está organizado."

(execute: `ls devops1-project/`)

"Temos quatro itens principais aqui. A pasta **app** contém todo o código PHP da
aplicação e o Dockerfile que customiza a imagem. A pasta **db** tem o script SQL
que cria a tabela e já insere alguns dados de exemplo. A pasta **monitoring** tem
todas as configurações do Prometheus e do Grafana. E o **docker-compose.yml** é o
arquivo central que orquestra todos os contêineres."

(execute: `ls devops1-project/app/`)

"Dentro de app, temos os arquivos PHP — index, create, edit e delete — que formam
o CRUD. O header e footer são compartilhados por todas as páginas. E a pasta assets
guarda o CSS e o logotipo da empresa."

---

## PARTE 3 — O BANCO DE DADOS  (≈45 seg)

[TELA — abra o arquivo db/init.sql no editor ou terminal]

"Agora vou mostrar o banco de dados. A aplicação usa uma única tabela chamada
**tarefas**, com oito colunas: id, titulo, descricao, responsavel, prioridade,
status, prazo e criado_em."

"Esse script é executado automaticamente quando o contêiner do MySQL sobe pela
primeira vez, criando a tabela e inserindo alguns dados de exemplo."

"Também criei aqui o usuário 'exporter', que é usado depois pelo mysqld-exporter
para coletar métricas do banco — isso faz parte do diferencial."

---

## PARTE 4 — DNS E CERTIFICADO DIGITAL  (≈1 min)

[TELA — abra o terminal]

"Antes de mostrar a aplicação, vou mostrar como configurei o domínio e o certificado
digital para que a aplicação rode em HTTPS."

"Para o DNS, adicionei uma entrada no arquivo /etc/hosts do servidor, mapeando o
domínio taskflow.test para o endereço local."

(execute: `cat /etc/hosts | grep taskflow`)

"Assim, quando o navegador acessa taskflow.test, o sistema resolve para a máquina
local onde os contêineres estão rodando."

"Para o certificado, criei uma Autoridade Certificadora própria — uma CA local — usando
OpenSSL. Esse script aqui gerou a CA e o certificado do servidor assinado por ela."

(execute: `ls certs/`)

"Temos: ca.crt, que é o certificado da CA raiz; taskflow.crt, o certificado do servidor
assinado pela CA; e taskflow.key, a chave privada. O certificado é emitido para o domínio
taskflow.test."

(execute: `openssl x509 -in certs/taskflow.crt -noout -subject -dates`)

"O Apache foi configurado para usar esse certificado. O VirtualHost na porta 80
redireciona automaticamente para HTTPS, e na 443 o Apache usa o certificado para
criptografar a conexão."

---

## PARTE 5 — O DOCKERFILE  (≈45 seg)

[TELA — abra o arquivo app/Dockerfile]

"O Dockerfile é bem simples. Parto da imagem oficial **php:8.2-apache** do DockerHub,
instalo as extensões PDO e pdo_mysql necessárias para o PHP conectar ao MySQL, e habilito
os módulos rewrite e ssl do Apache."

"Depois copio o arquivo de configuração do VirtualHost SSL, habilito o site, e copio
os arquivos da aplicação para o diretório do Apache."

---

## PARTE 6 — O DOCKER-COMPOSE  (≈2 min)

[TELA — abra o arquivo docker-compose.yml no editor]

"Agora o arquivo mais importante: o **docker-compose.yml**. Ele define seis serviços
que sobem juntos."

"O primeiro é o **app** — construído a partir do Dockerfile que acabei de mostrar.
Ele expõe a porta 80 e recebe as variáveis de ambiente com as credenciais do banco."

"O segundo é o **db** — a imagem oficial MySQL 8.0. Ele tem um healthcheck configurado:
isso garante que o contêiner da aplicação só vai subir depois que o MySQL estiver
completamente pronto para aceitar conexões. É uma boa prática para evitar erros na
inicialização."

"Os próximos três serviços são o diferencial. O **mysqld-exporter** se conecta ao MySQL
e expõe métricas como número de queries e conexões ativas. O **cadvisor** monitora os
próprios contêineres Docker, coletando CPU e memória de cada um. E o **prometheus**
coleta os dados dos dois exporters e armazena."

"Por último o **grafana**, que se conecta ao Prometheus e exibe tudo em dashboards
visuais."

"Uma coisa importante: todos os serviços estão na mesma rede interna chamada
**taskflow-net**, então eles se comunicam pelo nome do serviço, sem precisar expor
portas desnecessariamente para fora."

"Os volumes nomeados db_data, prometheus_data e grafana_data garantem que os dados
persistam mesmo se os contêineres forem removidos."

---

## PARTE 7 — SUBINDO A APLICAÇÃO  (≈1 min)

[TELA — terminal, na pasta devops1-project]

"Agora vou subir tudo. O projeto ainda não está rodando, então vou executar:"

(execute: `docker compose up -d --build`)

"A flag --build reconstrói a imagem do app antes de subir. O Docker vai baixar as
imagens que ainda não existem localmente e subir todos os contêineres."

(aguarde terminar — deve demorar alguns segundos)

"Pronto. Vou verificar o status:"

(execute: `docker compose ps`)

"Todos os seis contêineres estão com status **Up**. O banco de dados está saudável,
o app está rodando na porta 80, o Prometheus na 9090 e o Grafana na 3000."

---

## PARTE 8 — DEMONSTRAÇÃO DO CRUD  (≈2 min)

[TELA — abra o navegador em https://taskflow.test]

"Agora vou mostrar a aplicação funcionando. Acesso pelo domínio taskflow.test, com
HTTPS. Repare no cadeado verde na barra do navegador — o certificado está válido,
assinado pela nossa CA local."

(mostre brevemente o certificado clicando no cadeado → Certificado válido → emissor TaskFlow Root CA)

"Aqui está a TaskFlow — repare no logotipo da empresa no cabeçalho, que aparece em
todas as páginas."

"Essa é a tela principal com a lista de tarefas. Já temos alguns registros de exemplo.
A tabela mostra o título, responsável, prioridade — com badges coloridos por nível —,
status e prazo. As tarefas estão ordenadas por prioridade."

"Vou criar uma nova tarefa. Clico em '+ Nova Tarefa'."

(clique em "+ Nova Tarefa")

"Preencho o formulário: título 'Gravar vídeo de apresentação', responsável 'Matheus',
prioridade Alta, prazo de hoje, status Pendente."

(preencha e salve)

"Perfeito. A tarefa foi criada e voltou para a lista, já aparecendo com o badge
vermelho de alta prioridade."

"Agora vou editar. Clico em Editar nessa tarefa."

(clique em Editar na tarefa recém-criada)

"Vou mudar o status para Em andamento."

(altere o status e salve)

"Atualizado. Repare que o badge mudou para azul — Em andamento."

"Por último, vou excluir uma das tarefas de exemplo."

(clique em Excluir em qualquer tarefa de exemplo, confirme)

"A tarefa foi removida. CRUD completo funcionando: Create, Read, Update e Delete."

---

## PARTE 9 — DIFERENCIAL: MONITORAMENTO  (≈2 min 30 seg)

[TELA — abra http://localhost:9090 no navegador]

"Agora o diferencial do trabalho: o monitoramento com Prometheus e Grafana."

"Aqui está o Prometheus. Vou em Status → Targets."

(clique em Status → Targets)

"Repare que os três targets estão com status **UP**: o cadvisor coletando métricas
dos contêineres, o mysqld-exporter coletando métricas do MySQL, e o próprio Prometheus
monitorando a si mesmo."

"Vou executar uma query rápida para demonstrar. Vou na aba Graph e digito:"

(clique em Graph, digite na caixa:)
`rate(container_cpu_usage_seconds_total{name=~".+"}[2m]) * 100`

(clique em Execute)

"Isso mostra o uso de CPU de cada contêiner nos últimos dois minutos. Já dá para ver
os dados chegando."

[TELA — abra http://localhost:3000]

"Agora o Grafana. Login: admin, senha admin."

(faça o login)

"A fonte de dados do Prometheus já está configurada automaticamente — não precisei
fazer nada manualmente, isso é provisionamento automático via arquivo YAML."

"Vou abrir o dashboard. Clico em Dashboards, pasta TaskFlow."

(navegue até Dashboards → TaskFlow → TaskFlow — Monitoramento)

"Esse dashboard foi provisionado automaticamente também. Ele tem quatro painéis:
CPU por contêiner, memória por contêiner, queries MySQL por segundo, e conexões
ativas no banco."

"Vou fazer algumas operações na aplicação para gerar carga."

(alterne para a aba da aplicação, crie mais 2 ou 3 tarefas, depois edite algumas)

(volte para o Grafana)

"Repare que as métricas se atualizaram em tempo real. O número de queries MySQL
aumentou enquanto eu estava fazendo operações na aplicação. Isso demonstra que o
monitoramento está integrado e funcionando de ponta a ponta."

---

## PARTE 10 — ENCERRAMENTO  (≈30 seg)

[CÂMERA — apareça com rosto]

"Para resumir: criei a empresa fictícia TaskFlow, com um sistema CRUD em PHP e MySQL,
totalmente conteinerizado com Docker Compose. Usei imagens oficiais do DockerHub,
um Dockerfile customizado para a aplicação, e organizei tudo em uma rede interna
isolada com volumes persistentes."

"O diferencial é o stack de monitoramento com Prometheus e Grafana, que mostra em
tempo real o comportamento dos contêineres e do banco de dados, tudo configurado
automaticamente pelo Docker Compose."

"Obrigado!"

---

## CHECKLIST ANTES DE GRAVAR

- [ ] Entrada no /etc/hosts: `grep taskflow /etc/hosts` deve mostrar `127.0.0.1 taskflow.test`
- [ ] CA instalada no navegador (Firefox: Configurações → Privacidade → Certificados → Importar `certs/ca.crt`)
- [ ] `docker compose down -v` para limpar tudo
- [ ] `docker compose up -d --build` para subir do zero
- [ ] Aguardar todos os contêineres ficarem `Up` antes de abrir o navegador
- [ ] Testar https://taskflow.test — deve abrir com cadeado sem aviso
- [ ] Deixar o terminal com fonte grande (zoom no terminal)
- [ ] Deixar o navegador com zoom em ~110% para o texto ficar visível
- [ ] Câmera ligada, microfone testado
- [ ] Cronometrar o ensaio: deve ficar entre 9 e 11 minutos

## COMANDOS DA GRAVAÇÃO (na ordem)

```bash
# 1. Limpar estado anterior (antes de gravar)
docker compose down -v

# 2. Subir tudo do zero
docker compose up -d --build

# 3. Verificar status
docker compose ps

# 4. Confirmar DNS
cat /etc/hosts | grep taskflow

# 5. Confirmar certificado
openssl x509 -in certs/taskflow.crt -noout -subject -dates
```

URLs na ordem de uso:
1. https://taskflow.test     — aplicação TaskFlow (com HTTPS e cadeado)
2. http://localhost:9090       — Prometheus (Status → Targets, depois Graph)
3. http://localhost:3000       — Grafana (admin/admin → Dashboards → TaskFlow)
