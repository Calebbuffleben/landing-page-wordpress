# Teste do Customizer API - Tema Doçura

## Problema Identificado

As imagens configuradas no WordPress Customizer não estão sendo exibidas no frontend do site.

## Diagnóstico

### 1. Verificar se o Customizer está funcionando

1. **Acesse o WordPress:**
   - URL: `http://localhost:8080`
   - Faça login como administrador

2. **Acesse o Customizer:**
   - Vá para **Aparência > Personalizar**
   - Ou clique em **Personalizar** na barra de administração

3. **Verifique as seções disponíveis:**
   - ✅ Seção Hero
   - ✅ Seção Sobre
   - ✅ Seção Produtos
   - ✅ Seção Depoimentos

### 2. Teste de Configuração de Imagem

#### **Teste 1: Imagem do Hero**
1. No Customizer, vá para **Seção Hero**
2. Clique em **Imagem do Hero**
3. Faça upload de uma imagem de teste
4. Clique em **Publicar**
5. Verifique se a imagem aparece no frontend

#### **Teste 2: Imagem da Seção Sobre**
1. No Customizer, vá para **Seção Sobre**
2. Clique em **Imagem da Seção Sobre**
3. Faça upload de uma imagem de teste
4. Clique em **Publicar**
5. Verifique se a imagem aparece no frontend

#### **Teste 3: Imagem de Produto**
1. No Customizer, vá para **Seção Produtos**
2. Configure um produto (título, descrição, categoria)
3. Clique em **Produto 1 - Imagem**
4. Faça upload de uma imagem de teste
5. Clique em **Publicar**
6. Verifique se a imagem aparece no frontend

#### **Teste 4: Imagem de Depoimento**
1. No Customizer, vá para **Seção Depoimentos**
2. Configure um depoimento (texto, nome, cargo)
3. Clique em **Depoimento 1 - Foto**
4. Faça upload de uma imagem de teste
5. Clique em **Publicar**
6. Verifique se a imagem aparece no frontend

### 3. Debug Information

Se você é administrador, verá uma caixa de debug no rodapé do site mostrando:
- Hero Image: URL ou "NÃO CONFIGURADA"
- About Image: URL ou "NÃO CONFIGURADA"
- Product 1 Image: URL ou "NÃO CONFIGURADA"
- Testimonial 1 Image: URL ou "NÃO CONFIGURADA"

### 4. Possíveis Problemas e Soluções

#### **Problema 1: Imagem não aparece após upload**
**Solução:**
- Verifique se clicou em **Publicar** no Customizer
- Recarregue a página do frontend
- Verifique se a imagem foi salva na biblioteca de mídia

#### **Problema 2: Erro ao fazer upload**
**Solução:**
- Verifique as permissões de pasta `/wp-content/uploads/`
- Verifique o tamanho máximo de upload no `php.ini`
- Verifique se o formato da imagem é suportado

#### **Problema 3: Imagem aparece quebrada**
**Solução:**
- Verifique se a URL da imagem está correta
- Verifique se o arquivo existe no servidor
- Verifique as permissões do arquivo

#### **Problema 4: Customizer não salva as configurações**
**Solução:**
- Verifique se o usuário tem permissões de administrador
- Verifique se não há conflitos de plugin
- Verifique se o tema está ativo

### 5. Verificação de Código

#### **Verificar se as configurações estão sendo salvas:**
```php
// No frontend, adicione este código temporariamente
<?php
if (current_user_can('administrator')) {
    echo '<pre>';
    echo 'Hero Image: ' . get_theme_mod('hero_image') . "\n";
    echo 'About Image: ' . get_theme_mod('about_image') . "\n";
    echo 'Product 1 Image: ' . get_theme_mod('product1_image') . "\n";
    echo 'Testimonial 1 Image: ' . get_theme_mod('testimonial1_image') . "\n";
    echo '</pre>';
}
?>
```

#### **Verificar se o hook está registrado:**
```php
// No functions.php, verifique se esta linha existe:
add_action('customize_register', 'docura_theme_customize_register');
```

### 6. Logs de Erro

Verifique os logs de erro do WordPress:
1. Acesse **Ferramentas > Site Health**
2. Verifique se há erros relacionados ao Customizer
3. Verifique os logs do servidor web (Apache/Nginx)

### 7. Teste de Fallback

Se as imagens não funcionarem, o tema deve mostrar:
- **Hero:** Ícone de bolo com texto "Doçuras Artesanais"
- **Sobre:** Ícone de usuário com texto "Foto da Renata"
- **Produtos:** Ícone de bolo com nome do produto
- **Depoimentos:** Ícone de usuário

### 8. Contato para Suporte

Se os problemas persistirem:
1. Verifique se o WordPress está atualizado
2. Desative plugins temporariamente para testar
3. Teste com um tema padrão do WordPress
4. Entre em contato com o desenvolvedor do tema

---

**Nota:** Este arquivo de teste deve ser removido após a resolução dos problemas. 