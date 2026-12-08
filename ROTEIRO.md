# Roteiro — Mesa 7

Marque `[x]` quando terminar uma tarefa e faça commit junto com o código dela.
O Claude lê este arquivo no início de cada sessão para saber onde você parou.

**Sprint atual:** 4.5

## Sprints 0–3 · Base, login, restaurante e tenancy ✅
- [x] Projeto criado, banco conectado e repositório no GitHub
- [x] Login e cadastro funcionando (feitos na mão)
- [x] Restaurante com slug, edição e painel
- [x] Middleware `ResolveRestaurant` e trait `BelongsToTenant`

## Sprint 4 · Categorias ✅ (com ressalva, resolvida no 4.5)
- [x] Migration com `unique(['restaurant_id','name'])`
- [x] CRUD de categorias no painel

## Sprint 4.5 · Consertar e provar — até 20/dez
- [x] Decidir: 1 restaurante por usuário ou vários? Anotar o porquê no `APRENDIZADOS.md`
- [x] Criar o `APRENDIZADOS.md`
- [x] Arrumar o `ExampleTest` (`/` redireciona)
- [ ] Teste: outro usuário recebe 404 ao apagar meu restaurante
- [ ] Teste: outro usuário recebe 404 ao editar minha categoria pelo ID
- [ ] Teste: criar categoria sem `sort_order` funciona
- [ ] Teste: slug duplicado ou com maiúscula é recusado
- [ ] Renomear `restaurant()` para `restaurants()` e tirar o `isAdmin` com id fixo
- [ ] Reescrever `BelongsToTenant` e `ResolveRestaurant` sem olhar o original
- [ ] Escrever um parágrafo explicando o tenancy pra um colega júnior

**Pronto quando:** suíte do Pest verde e o isolamento entre restaurantes provado por teste.

## Sprint 5 · Itens do cardápio — até 17/jan
- [ ] Migration `items` (preço em centavos, inteiro)
- [ ] Model `Item` com `BelongsToTenant`, relações e factory
- [ ] CRUD com validação (R$ digitado → centavos)
- [ ] Upload de imagem (`storage:link`, disco public)
- [ ] Teste: item de outro restaurante dá 404
- [ ] Teste: 12,90 vira 1290 no banco
- [ ] Teste: upload com `Storage::fake()`

**Pronto quando:** dá pra cadastrar um cardápio inteiro pelo painel.

## Sprint 6 · Página pública por caminho — até 7/fev
- [ ] Rota `/c/{slug}` fora do grupo auth
- [ ] Entender e decidir como lidar com o global scope sem usuário logado
- [ ] Categorias com itens via `with()`, sem N+1
- [ ] Esconder itens indisponíveis
- [ ] Layout mobile-first
- [ ] Teste: a página mostra só itens daquele restaurante
- [ ] Teste: slug inexistente dá 404

**Pronto quando:** você abre o link no celular e o cardápio está bonito.

## Sprint 7 · QR code — até 28/fev
- [ ] Escolher um pacote de QR compatível com a versão do Laravel
- [ ] Gerar o QR do link público no painel
- [ ] Botão de download em PNG ou SVG
- [ ] Teste: só o dono acessa a tela do QR
- [ ] Opcional: subdomínio

**Pronto quando:** você escaneia o QR e cai no cardápio.

## v1 · No ar e no portfólio — março
- [ ] Deploy
- [ ] README real explicando o multi-tenant
- [ ] Post no LinkedIn
- [ ] Retrospectiva e decisão do próximo passo

## Parque de ideias (só depois da v1)
- Drag and drop na ordenação · cor de destaque · item esgotado · horário de funcionamento
- Logo na página pública · pedir pelo WhatsApp · contador de visualizações · domínio próprio