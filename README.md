# 💱 Conversor de Moedas — PHP & API Banco Central

Aplicação web desenvolvida em **PHP puro** que consome a API oficial do Banco Central do Brasil (PTAX) para converter valores de Real (BRL) para Dólar (USD) utilizando a cotação atualizada em tempo real.

---

## 🚀 Sobre o Projeto e Minha Jornada

Este projeto é um dos muitos que irei realizar.

Atualmente trabalho no  Metrô - Cia. do Metropolitano de São Paulo e por utilizarmos PHP tenho um objetivo claro: aprender a desenvolver e dar manutenção em aplicações internas, contribuindo com melhorias e soluções digitais no meu ambiente de trabalho. 

Como já tive um contato inicial com Java e lógica de programação, consegui absorver rápido a estrutura da linguagem, manipulação de formulários (`$_GET`), consumo de dados externos em `JSON` e internacionalização de moedas (`intl`).

---

## 🛠️ Tecnologias e Conceitos Aplicados

* **PHP 8+:** Manipulação de requisições (`$_GET`), tratamento de datas (`date` / `strtotime`) e decodificação de `JSON`.
* **Consumo de API REST:** Integração dinâmica com a API PTAX do **Banco Central do Brasil** (`olinda.bcb.gov.br`).
* **Internacionalização (`intl`):** Uso do `NumberFormatter` para formatação monetária padrão (`pt_BR`).
* **HTML5 & CSS3:** Interface responsiva em tema escuro (Dark Mode com detalhes neon) construída com variáveis CSS para fácil manutenção. (CSS utilizei IA para ajudar acelerar o processo)

---

## ⚙️ Pré-requisitos para rodar localmente

Como o projeto consome uma API externa via `HTTPS` e utiliza formatação nativa de moedas, certifique-se de que as seguintes extensões estejam habilitadas no seu arquivo `php.ini`:

```ini
extension=openssl
extension=intl
```

### Passo a passo:
1. Clone este repositório:
   ```bash
   git clone https://github.com/marcos-mauricio1/conversor-moedas-php.git
   ```
2. Acesse a pasta do projeto pelo terminal e inicie o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
   ```
3. Abra o navegador em `http://localhost:8000`.

---

## 📈 Próximos Passos (Roadmap)

Conforme avanço nos estudos — especialmente na transição para Programação Orientada a Objetos (POO) em PHP — pretendo evoluir este projeto ou trazer outros mais interessantes