# Guia de Configuração de Imagens - Tema Doçura

## Visão Geral

O tema Doçura agora suporta imagens reais em todas as seções principais. Este guia explica como configurar as imagens através do WordPress Customizer.

## Como Configurar Imagens

### 1. Acesse o Customizer
1. Faça login no painel administrativo do WordPress
2. Vá para **Aparência > Personalizar**
3. Ou clique em **Personalizar** na barra de administração

### 2. Seções com Suporte a Imagens

#### **Seção Hero**
- **Localização:** Seção Hero > Imagem do Hero
- **Descrição:** Imagem principal da seção hero
- **Tamanho recomendado:** 600x400px ou similar
- **Formato:** JPG, PNG, WebP

#### **Seção Sobre**
- **Localização:** Seção Sobre > Imagem da Seção Sobre
- **Descrição:** Foto da Renata ou imagem representativa
- **Tamanho recomendado:** 400x500px ou similar
- **Formato:** JPG, PNG, WebP

#### **Seção Produtos**
- **Localização:** Seção Produtos > Produto X > Imagem do Produto
- **Descrição:** Imagens dos produtos (até 6 produtos)
- **Tamanho recomendado:** 400x300px ou similar
- **Formato:** JPG, PNG, WebP

#### **Seção Depoimentos**
- **Localização:** Seção Depoimentos > Depoimento X > Imagem do Depoimento
- **Descrição:** Fotos dos clientes (até 5 depoimentos)
- **Tamanho recomendado:** 100x100px (avatar) ou similar
- **Formato:** JPG, PNG, WebP

### 3. Como Fazer Upload de Imagens

1. **No Customizer:**
   - Clique no campo de imagem
   - Clique em "Selecionar Imagem"
   - Faça upload de uma nova imagem ou selecione uma existente
   - Clique em "Escolher Imagem"

2. **Formatos Suportados:**
   - JPG/JPEG
   - PNG
   - WebP
   - GIF

3. **Tamanhos Recomendados:**
   - **Hero:** 600x400px
   - **Sobre:** 400x500px
   - **Produtos:** 400x300px
   - **Depoimentos:** 100x100px

### 4. Placeholders

Se nenhuma imagem for configurada, o tema exibirá automaticamente:
- **Hero:** Ícone de bolo com texto "Doçuras Artesanais"
- **Sobre:** Ícone de usuário com texto "Foto da Renata"
- **Produtos:** Ícone de bolo com nome do produto
- **Depoimentos:** Ícone de usuário com nome do autor

### 5. Otimização de Imagens

Para melhor performance:
1. **Comprima as imagens** antes do upload
2. **Use formatos modernos** como WebP quando possível
3. **Mantenha tamanhos razoáveis** (não muito grandes)
4. **Use nomes descritivos** para as imagens

### 6. Responsividade

Todas as imagens são automaticamente responsivas:
- **Desktop:** Tamanho completo
- **Tablet:** Redimensionadas proporcionalmente
- **Mobile:** Otimizadas para telas pequenas

### 7. Exemplo de Configuração

Para configurar a imagem do hero:
1. Vá para **Aparência > Personalizar**
2. Clique em **Seção Hero**
3. Clique em **Imagem do Hero**
4. Faça upload de uma imagem de bolo ou confeitaria
5. Clique em **Publicar**

### 8. Solução de Problemas

**Imagem não aparece:**
- Verifique se a imagem foi salva no Customizer
- Recarregue a página
- Verifique se o formato é suportado

**Imagem muito grande/pequena:**
- Ajuste o tamanho da imagem antes do upload
- Use ferramentas de edição online se necessário

**Problemas de carregamento:**
- Verifique a conexão com a internet
- Tente fazer upload novamente
- Verifique as permissões de arquivo

## Estrutura de Arquivos

```
wordpress/wp-content/themes/docura-theme/
├── images/                    # Pasta para imagens do tema
│   └── hero-example.jpg      # Exemplo de imagem
├── style.css                 # Estilos CSS
├── index.php                 # Template principal
├── functions.php             # Funções do tema
└── IMAGENS-GUIDE.md         # Este arquivo
```

## Suporte

Para dúvidas sobre configuração de imagens:
1. Consulte este guia
2. Verifique a documentação do WordPress
3. Entre em contato com o desenvolvedor do tema

---

**Nota:** Este tema foi desenvolvido para funcionar perfeitamente com ou sem imagens configuradas. Os placeholders garantem que o site sempre tenha uma aparência profissional. 