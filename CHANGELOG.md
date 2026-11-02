# Changelog

## 0.1.0

Primeira versão.

- Layout `<x-kole::estrutura>` igual à `Estrutura` do kole-react: sidebar
  recolhível (lembrada no navegador), grupos em sanfona ou em painel lateral,
  gaveta no celular, topbar com busca do menu (Ctrl+K), densidade, tema,
  notificações e menu do usuário.
- Menu registrado uma vez com `Kole::menu()`: item com rota inexistente,
  sem permissão (`can`) ou grupo vazio somem sem erro; item ativo pela rota
  mais específica; trilha automática; `Kole::menuParaInertia()` entrega o
  mesmo menu no formato do kole-react.
- Componentes: `pagina`, `tema-inicial`, `cabecalho-pagina`, `trilha`,
  `tela-login`, `botao`, `acao-linha`, `form`, `form-secao`, `campo`,
  `campo-texto`, `campo-senha`, `campo-textarea`, `campo-select`,
  `campo-marcacao`, `tabela`, `tabela-ordenar`, `paginacao`, `card`, `status`,
  `badge`, `avatar`, `vazio`, `icone`, `alerta`, `dialogo`, `confirmacao` e
  `toasts`.
- Campos ligados ao `old()` e ao `$errors`; paginação do Laravel; mensagens da
  sessão viram avisos; confirmação por `data-lp-confirmar`.
- CSS copiado do @celke/kole-react 0.2.0 (camada `@layer kole`, tema
  `sistema`, ponte do Tailwind) e 117 ícones do Lucide 1.60.0.
- JS sem dependência e compatível com CSP estrita (nonce do Vite ou scripts em
  arquivo; sem `style`/`on*` inline nem `eval`).
- Requer PHP 8.2+ e Laravel 12 ou 13 (CI com PHP 8.2, 8.3 e 8.4); testado
  também com Playwright num projeto Laravel 13 zero.
