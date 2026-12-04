# Homologação manual pendente
- Ativar em WordPress com PHP 8.1+; confirmar ausência de erros.
- Diagnóstico com token válido, inválido, URL incorreta e indisponibilidade de rede.
- Comparar os três shortcodes com os testes temporários, inclusive serviço de 660 minutos.
- Testar data inválida, IDs inválidos, resposta vazia, JSON inválido e HTTP 401/403/500.
- Confirmar ausência de tokens, emails, telefones e campos internos no HTML e cache.
- Testar cache 0/300 e atualização de catálogo; excluir disponibilidade de cache de página.
- Testar dois subsites com credenciais diferentes e um sem configuração.
- Confirmar que usuário sem manage_options não acessa diagnóstico e nonce inválido é rejeitado.
- Verificar catálogo completo; paginação poderá ser necessária.
