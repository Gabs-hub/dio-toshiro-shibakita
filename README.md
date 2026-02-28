# 🐳 Microsserviços com Docker — Projeto Toshiro Shibakita (Melhorado)

Projeto inspirado no desafio da DIO com o Toshiro Shibakita, evoluído com boas práticas de containerização.

## 🏗️ Arquitetura

```
[Usuário]
    │
    ▼
[Nginx :4500]  ← Load Balancer
    │
    ├──▶ [php-app-1 (PHP-FPM)]
    ├──▶ [php-app-2 (PHP-FPM)]
    └──▶ [php-app-3 (PHP-FPM)]
              │
              ▼
         [MySQL 8.0]
```

## ✅ Melhorias em relação ao original

| Original | Melhorado |
|---|---|
| IPs hardcoded no nginx.conf | DNS interno do Docker |
| Senha hardcoded no index.php | Variáveis de ambiente via `.env` |
| Sem docker-compose | `docker-compose.yml` completo |
| MySQL externo (EC2) | MySQL containerizado com healthcheck |
| SQL injection possível | Prepared Statements |
| Sem PRIMARY KEY na tabela | Tabela com PK e timestamp |
| PHP sem versão fixada | PHP 8.2-FPM-Alpine |

## 🚀 Como rodar

### Pré-requisitos
- Docker >= 24
- Docker Compose >= 2.x

### 1. Clone o repositório
```bash
git clone https://github.com/seu-usuario/seu-repo.git
cd seu-repo
```

### 2. Configure o .env
```bash
cp .env.example .env
# Edite as senhas conforme necessário
```

### 3. Suba os containers
```bash
docker compose up -d --build --scale php-app=3
```

### 4. Acesse no navegador
```
http://localhost:4500
```

### 5. Verifique os containers rodando
```bash
docker compose ps
```

### 6. Veja os logs
```bash
docker compose logs -f
```

### 7. Derrubar tudo
```bash
docker compose down -v
```

## 📁 Estrutura do projeto

```
.
├── docker-compose.yml  # Orquestração de todos os serviços
├── Dockerfile          # Imagem PHP-FPM customizada
├── nginx.conf          # Config do Load Balancer
├── index.php           # Aplicação PHP
├── banco.sql           # Script de criação do banco
├── .env                # Variáveis de ambiente (não versionar!)
├── .gitignore
└── README.md
```

## 🔐 Segurança
- Credenciais sempre via variáveis de ambiente
- `.env` no `.gitignore` — **nunca commite senhas!**
- Prepared Statements contra SQL Injection
- Containers em rede privada isolada

---
Inspirado no projeto original de [@denilsonbonatti](https://github.com/denilsonbonatti/toshiro-shibakita)
