# Global Impact & Sustainability Summit — Landing Page

Landing page de inscrição para evento de sustentabilidade, construída com PHP puro, Bootstrap 5 e JavaScript.
---

## Requisitos

- PHP >= 7.4
- Navegador
- Sem dependências externas além das CDNs do Bootstrap (carregadas automaticamente)

---

## Como rodar

1. Abra o terminal na pasta do projeto:

```bash
cd caminho/para/formulário
```

2. Suba o servidor embutido do PHP:

```bash
php -S localhost:8000
```

3. Acesse no navegador:

```
http://localhost:8000
```

---

## Estrutura de Arquivos

```
formulário/
│
├── index.php          → Página principal (HTML gerado pelo PHP + formulário)
│
├── css/
│   └── style.css      → Estilos customizados (paleta preto/branco com laranja como destaque)
│
├── js/
│   └── main.js        → Interatividade: máscara, contador, campo condicional, validação, preview, sucesso
│
├── includes/
│   └── data.php       → Arrays PHP com tipos de participante e interesses
│
├── README.md          → Este arquivo (instruções de execução)
└── EXPLICACAO.md      → Explicação técnica detalhada de cada parte do projeto
```

---

## Funcionalidades

| Funcionalidade | Implementação |
|---|---|
| Hero + Sobre | HTML/CSS Bootstrap 5 |
| Opções do formulário | Arrays PHP + `foreach` |
| Máscara de telefone | JavaScript Vanilla (`input` event) |
| Campo condicional (Empreendedor) | JS: evento `change` no select |
| Limite de 3 interesses | JS: desabilita checkboxes excedentes |
| Contador de caracteres | JS: evento `input` na textarea |
| Preview sem POST | JS: modal Bootstrap 5 preenchido dinamicamente |
| Validação de formulário | JS: intercepta `submit`, valida cada campo com mensagens de erro |
| Mensagem de sucesso | JS: oculta o form e exibe confirmação após envio válido |
| Layout responsivo | Bootstrap 5 grid + CSS mobile-first |
