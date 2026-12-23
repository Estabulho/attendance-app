# Attendance App

Aplicação web de gestão de assiduidade e recursos humanos, construída em PHP e MySQL.

Permite registar entradas e saídas de colaboradores com validação por geolocalização e enviar notificações push no navegador.

> Projeto open source baseado na experiência de desenvolvimento de uma aplicação de assiduidade/RH em contexto de estágio. Código reescrito de raiz para fins públicos, sem dados nem código de terceiros.

## Funcionalidades

- Registo de entrada/saída (clock-in / clock-out)
- Validação de localização no momento do registo
- Histórico de registos por colaborador
- Notificações push no navegador (Web Push)
- Interface web simples e responsiva

## Stack

- PHP 8+ (POO)
- MySQL
- HTML/CSS/JavaScript
- Service Worker para notificações push

## Como correr localmente

1. Clona o repositório
2. Cria a base de dados a partir de `database/schema.sql`
3. Copia `.env.example` para `.env` e preenche as credenciais da base de dados
4. Arranca o servidor embutido do PHP:

```bash
php -S localhost:8000 -t public
```

5. Abre http://localhost:8000

## Estrutura

```
public/     Ponto de entrada e assets públicos
src/        Lógica da aplicação (PHP)
database/   Schema da base de dados
```

## Licença

MIT — vê [LICENSE](LICENSE).
