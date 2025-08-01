# Guia da Imagem de Fundo do Hero - Tema Doçura

## ✅ Mudanças Implementadas

### **1. Remoção da Imagem Alinhada à Direita**
- ❌ **Removido:** A imagem que ficava alinhada à direita na seção hero
- ❌ **Removido:** O layout em grid de duas colunas
- ✅ **Implementado:** Layout centralizado em coluna única

### **2. Imagem de Fundo Responsiva**
- ✅ **Adicionado:** Suporte a imagem de fundo via Customizer API
- ✅ **Implementado:** Imagem limpa sem filtros ou overlays
- ✅ **Otimizado:** Responsividade para todos os dispositivos

### **3. Layout de Texto Flexível**
- ✅ **Adicionado:** Opção de texto centralizado ou posicionado à esquerda
- ✅ **Implementado:** Controle via Customizer API
- ✅ **Responsivo:** Adaptação automática para mobile

### **4. Layout Flexível**
- ✅ **Centralizado:** Título, subtítulo e botões (padrão)
- ✅ **À esquerda:** Texto posicionado no lado esquerdo, lado direito livre
- ✅ **Responsivo:** Adaptação automática para mobile

## 🎨 Como Configurar a Imagem de Fundo

### **1. Acesse o Customizer:**
1. Vá para **Aparência > Personalizar**
2. Clique em **Seção Hero**
3. Configure **Imagem do Hero** e **Alinhamento do Texto**

### **2. Configure a Imagem:**
1. Clique em **Selecionar Imagem**
2. Escolha uma imagem de alta qualidade
3. Clique em **Publicar**

### **3. Configure o Layout:**
1. Selecione **Alinhamento do Texto**
2. Escolha entre **Centralizado** ou **Esquerda**
3. Clique em **Publicar**

### **4. Recomendações de Imagem:**
- **Resolução:** Mínimo 1920x1080px
- **Formato:** JPG, PNG ou WebP
- **Tamanho:** Máximo 2MB
- **Conteúdo:** Imagens relacionadas à confeitaria
- **Contraste:** Escolha imagens com bom contraste para garantir legibilidade do texto

### **5. Dicas de Layout:**
- **Centralizado:** Ideal para imagens com foco central
- **Esquerda:** Texto posicionado à esquerda, lado direito livre para destaque
- **Mobile:** Sempre centralizado para melhor experiência

## 📱 Responsividade Implementada

### **Desktop (> 768px):**
- Imagem de fundo em tela cheia
- Sem filtros ou overlays
- **Centralizado:** Texto centralizado com largura máxima de 800px
- **Esquerda:** Texto posicionado à esquerda com largura máxima de 800px, lado direito livre

### **Tablet (768px):**
- Imagem de fundo otimizada
- Sem filtros ou overlays
- **Centralizado:** Texto centralizado
- **Esquerda:** Texto centralizado (adaptação responsiva)

### **Mobile (480px):**
- Imagem de fundo em tela cheia
- Sem filtros ou overlays
- **Sempre centralizado:** Para melhor experiência mobile
- Botões em coluna única
- Texto otimizado para leitura

## 🎯 Benefícios da Nova Implementação

### **1. Visual Impactante:**
- Imagem de fundo cria atmosfera imersiva
- Imagem limpa sem interferências visuais
- Layout centralizado foca a atenção

### **2. Responsividade Total:**
- Funciona perfeitamente em todos os dispositivos
- Adaptação automática de tamanho e posicionamento
- Imagem limpa em todos os breakpoints

### **3. Performance Otimizada:**
- CSS otimizado para carregamento rápido
- Imagem de fundo carregada apenas quando configurada
- Fallback para gradiente quando não há imagem

### **4. Customização Fácil:**
- Interface intuitiva no Customizer
- Preview em tempo real
- Sem necessidade de editar código

## 🔧 Código Implementado

### **Template (index.php):**
```php
<?php $hero_image = get_theme_mod('hero_image'); ?>
<section class="hero<?php echo !empty($hero_image) ? ' has-background-image' : ''; ?>" 
         id="home"<?php echo !empty($hero_image) ? ' style="background-image: url(' . esc_url($hero_image) . ');"' : ''; ?>>
```

### **CSS Principal:**
```css
.hero {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
```

### **CSS Mobile:**
```css
@media (max-width: 768px) {
    .hero {
        background-position: center center;
        background-size: cover;
    }
}

@media (max-width: 480px) {
    .hero {
        background-position: center center;
        background-size: cover;
    }
}
```

## 🎨 Personalização Avançada

### **1. Mudar Posicionamento da Imagem:**
Altere o `background-position` no arquivo `style.css`:
```css
.hero {
    background-position: center top; /* ou center bottom, left center, etc. */
}
```

### **2. Ajustar Tamanho da Imagem:**
Modifique o `background-size`:
```css
.hero {
    background-size: contain; /* ou cover, 100% 100%, etc. */
}
```

### **3. Adicionar Efeitos:**
Para adicionar filtros ou overlays personalizados:
```css
.hero.has-background-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.3); /* Overlay personalizado */
}
```

## 🚀 Próximos Passos

1. **Teste a funcionalidade:** Configure uma imagem no Customizer
2. **Verifique a responsividade:** Teste em diferentes dispositivos
3. **Otimize a imagem:** Use imagens de alta qualidade com bom contraste
4. **Personalize se necessário:** Adicione filtros ou overlays conforme sua preferência

---

**Nota:** A implementação mantém total compatibilidade com o Customizer API existente e adiciona funcionalidade de imagem de fundo responsiva sem filtros ou overlays. 