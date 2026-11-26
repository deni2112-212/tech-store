<script setup>
defineProps({ product: { type: Object, required: true } })
const emit = defineEmits(['add'])
</script>
<template>
  <article class="product-card">
    <div class="image-wrap"><img :src="product.image" :alt="product.name" loading="lazy" @error="$event.target.src='https://placehold.co/600x400/172337/ffffff?text=TechNova'"/><span class="category-tag">{{ product.category }}</span></div>
    <div class="product-info"><h3>{{ product.name }}</h3><p class="product-description">{{ product.description }}</p><div class="product-bottom"><strong>{{ product.price.toLocaleString('uk-UA') }} ₴</strong><button class="add-btn" @click="emit('add', product)">До кошика <span>＋</span></button></div></div>
  </article>
</template>
