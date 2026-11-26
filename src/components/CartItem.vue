<script setup>
defineProps({ item: { type: Object, required: true } })
const emit = defineEmits(['increase','decrease','remove'])
</script>
<template>
  <div class="cart-item"><img :src="item.image" :alt="item.name" @error="$event.target.src='https://placehold.co/120x100/172337/ffffff?text=Tech'"/><div class="cart-item-details"><h4>{{ item.name }}</h4><strong>{{ (item.price * item.quantity).toLocaleString('uk-UA') }} ₴</strong><div class="quantity"><button @click="emit('decrease', item.id)" aria-label="Зменшити">−</button><span>{{ item.quantity }}</span><button @click="emit('increase', item.id)" aria-label="Збільшити">＋</button><button class="remove" @click="emit('remove', item.id)" aria-label="Видалити">✕</button></div></div></div>
</template>
