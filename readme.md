# Exercícios de Lógica com PHP e Formulários

Este repositório contém uma coleção de scripts em PHP estruturado desenvolvidos para praticar conceitos fundamentais de programação web, manipulação de dados de formulários (`$_POST`), validação de tipos, sanitização de segurança e estruturas de controle.

---

## Conceitos Praticados

* **Validação de Dados:** Uso de `filter_var` com filtros como `FILTER_VALIDATE_FLOAT` e `FILTER_VALIDATE_INT`.
* **Segurança:** Tratamento de saídas com `htmlspecialchars` para evitar vulnerabilidades de Cross-Site Scripting (XSS).
* **Estruturas de Controle:** Aplicação prática de condicionais (`if`, `elseif`, `else`), seleções (`switch/case`) e laços de repetição (`for`, `while`, `foreach`).
* **Manipulação de Arrays:** Coleta e processamento de dados dinâmicos vindos de múltiplos campos de formulário.

---

## Estrutura do Projeto

O projeto está dividido em blocos de lógica, organizados por nível de complexidade:

### Bloco 1: Algoritmos Sequenciais (Cálculos Simples)
* **`conversor.php`:** Conversor de Reais (R$) para Dólar (US$) baseado na cotação do dia.
* **`retangulo.php`:** Calculadora que lê a base e a altura de um retângulo e retorna sua área e perímetro.
* **`consumo.php`:** Script para calcular o consumo médio de combustível (Km/L) de um veículo.

### Bloco 2: Estruturas Condicionais (`if` / `else`)
* **Situação do Aluno:** Calcula a média de duas notas e define se o aluno está Aprovado, em Recuperação ou Reprovado.
* **Verificador de Idade:** Retorna a obrigatoriedade ou faculdade do voto baseado no ano de nascimento.
* **Par ou Ímpar:** Identifica se o número inteiro enviado é par ou ímpar usando o operador de módulo (`%`).

### Bloco 3: Estruturas Condicionais (`switch` / `case`)
* **Dia da Semana:** Exibe o nome do dia por extenso correspondente a um número de 1 a 7.
* **Calculadora Simples:** Realiza as 4 operações matemáticas básicas tratando exceções como a divisão por zero.
* **Mês por Extenso:** Converte o número do mês (1 a 12) em seu respectivo nome.

### Bloco 4: Laços de Repetição (`for` / `while`)
* **Fatorial:** Calcula o fatorial de um número inteiro ($N!$).
* **Somatório:** Soma todos os valores consecutivos de 1 até o número informado.
* **Sequência de Pares:** Varre um intervalo numérico estipulado pelo usuário e exibe apenas os valores pares.

### Bloco 5: Manipulação de Arrays
* **Média de Vários Valores:** Recebe um array de notas dinâmicas e processa a média aritmética usando `foreach`.
* **Lista de Compras:** Captura dados vindos de múltiplos checkboxes e renderiza uma lista limpa.
* **Encontrar o Maior Valor:** Percorre um array de números e isola o maior valor inserido.

---

## 🚀 Como Executar o Projeto

1. Certifique-se de ter um ambiente de servidor local instalado (ex: **XAMPP**, **Laragon** ou **WampServer**).
2. Clone este repositório ou copie os arquivos para a pasta raiz do seu servidor (geralmente `htdocs` ou `www`).
3. Inicialize os serviços do **Apache**.
4. Abra o navegador e acesse:
   ```text
   http://localhost/nome-da-sua-pasta/nome_do_arquivo.php

---

## Recursos Utilizados
* **PHP 8.x (Estruturado)**
* **HTML5 para estruturação dos formulários**
* **CSS3 para estilização básica das caixas de resultado e mensagens de erro**

---

## Autor
Esse projeto foi feito pelo aluno Maicon Ferreira Machado - ULBRA São Lucas, Téc. Informática - Módulo 3.