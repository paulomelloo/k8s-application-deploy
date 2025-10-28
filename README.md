# 🐳 GCP Kubernetes Full-Stack Deployment (PHP + MySQL)

Este repositório contém os arquivos de configuração (Dockerfiles e manifestos YAML) para realizar o deploy de uma aplicação Full-Stack simples em um cluster **Google Kubernetes Engine (GKE)**.

A aplicação consiste em um Backend PHP (Apache), que se conecta a um banco de dados MySQL para persistência de dados. O armazenamento utiliza **Google Cloud FileStore** para garantir alta disponibilidade e persistência.

---

## 🚀 Arquitetura do Projeto

A solução está dividida nos seguintes componentes, rodando sobre a infraestrutura do **Google Cloud Platform (GCP)**:

| Componente | Tipo de Recurso K8s | Função | Observação |
| :--- | :--- | :--- | :--- |
| **Backend** (PHP) | `Deployment` e `Service (LoadBalancer)` | Processa requisições `POST` e insere dados no MySQL. | Exposto publicamente via External-IP do GCP. |
| **Banco de Dados** (MySQL) | `Deployment` e `Service (ClusterIP: None)` | Armazena a base de dados `meubanco` com a tabela `mensagens`. | Acesso interno ao cluster. |
| **Persistência** | `PersistentVolumeClaim (PVC)` | Garante que os dados do MySQL não sejam perdidos. | Provisionado pelo **Google Cloud FileStore**. |

---

## 📂 Estrutura de Diretórios
```sh
Projeto/
├── backend/
│   ├── conexao.php         # Script de conexão e lógica de inserção
│   ├── Dockerfile          # Imagem do Backend (PHP 7.4 + Apache)
│   ├── index.php           # Endpoint para receber dados
│
├── database/
│   ├── Dockerfile          # Imagem do MySQL 5.7
│   └── sql.sql             # Script de inicialização da tabela 'mensagens'
│
├── frontend/               # Simulação do cliente (celular/browser)
│   ├── css.css
│   ├── index.html
│   └── js.js
│
├── deploy.yml              # Manifestos: PVC, Deploy PHP, Deploy MySQL
├── services.yml            # Manifestos: Service PHP (LoadBalancer), Service MySQL (Headless)
└── script.bat              # Script para automatizar Build, Push e Deploy (Windows)
```
---

## 🛠️ Pré-requisitos

Para rodar este projeto, você precisará ter instalado:

1.  **Acesso ao Google Cloud Platform (GCP):** Um projeto ativo e um cluster **GKE** configurado.
2.  **Google Cloud FileStore:** Uma instância de FileStore deve estar provisionada e acessível pelo GKE.
3.  **Docker:** Para construir e enviar as imagens.
4.  **kubectl e gcloud CLI:** Ferramentas de linha de comando para interagir com o cluster e o GCP.
5.  **Conta no Docker Hub:** Para fazer o push das imagens.

---

## 📋 Como Fazer o Deploy

O deploy está automatizado através do script `script.bat`. Certifique-se de estar logado no Docker Hub (`docker login`) e de ter o contexto do `kubectl` apontando para o seu cluster GKE.

1.  **Executar o Script de Deploy:**
    ```bash
    .\script.bat
    ```

    *O script irá:*
    * Construir as imagens Docker (`paulomelloo/projeto-php-backend:1.0` e `paulomelloo/projeto-mysql-db:1.0`).
    * Fazer o push para o Docker Hub.
    * Aplicar os manifestos `services.yml` e `deploy.yml` no cluster GKE.

2.  **Obter o IP de Acesso:**

    Aguarde alguns minutos até que o Service `php` receba um `EXTERNAL-IP`.
    ```bash
    kubectl get services php
    ```

3.  **Testar a Aplicação:**

    Use o **EXTERNAL-IP** (ex: `http://35.239.35.73`) para testar a inserção de dados.

    ```bash
    # Exemplo de teste usando o PowerShell
    $IP_DO_LOADBALANCER="<SEU_EXTERNAL_IP>"
    Invoke-WebRequest -Method Post `
      -Body @{nome="Teste"; email="teste@app.com"; comentario="Funcionou!"} `
      -Uri "http://$IP_DO_LOADBALANCER"
    ```

4.  **Verificar o Banco de Dados:**
    ```bash
    kubectl exec -it <NOME_DO_POD_MYSQL> -- mysql -u root -pSenha123 meubanco -e "SELECT * FROM mensagens;"
    ```

---

## ⚙️ Configurações Importantes

### Conexão MySQL
* **Nome do Host (Service):** `mysql-connection` (definido em `conexao.php`)
* **Usuário:** `root`
* **Senha:** `Senha123`
* **Banco de Dados:** `meubanco`

### Estrutura da Tabela `mensagens`
* `id` (int)
* `nome` (varchar)
* `email` (varchar)
* `comentario` (varchar)
