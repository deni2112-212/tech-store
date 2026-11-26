<script setup>
import { computed, ref, watch } from 'vue'
import ProductCard from './components/ProductCard.vue'
import CartItem from './components/CartItem.vue'
const products = ref([
 {id:1,name:'GeForce RTX 4070 SUPER',category:'Відеокарти',price:28999,description:'Потужна графіка для ігор та творчості.',image:'https://images.unsplash.com/photo-1591488320449-011701bb6704?auto=format&fit=crop&w=900&q=85'},
 {id:2,name:'AMD Radeon RX 7800 XT',category:'Відеокарти',price:23999,description:'Висока продуктивність у сучасних іграх.',image:'https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&w=900&q=85'},
 {id:3,name:'ASUS TUF Gaming 27”',category:'Монітори',price:11999,description:'27 дюймів, швидка частота оновлення.',image:'https://images.unsplash.com/photo-1527219525722-f9767b6b9a9b?auto=format&fit=crop&w=900&q=85'},
 {id:4,name:'Samsung Odyssey 32”',category:'Монітори',price:16999,description:'Захопливий екран для ігор і роботи.',image:'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=900&q=85'},
 {id:5,name:'Intel Core i7-14700K',category:'Процесори',price:17999,description:'Багатозадачність та висока швидкість.',image:'https://images.unsplash.com/photo-1591799264318-7e6efb5ddb18?auto=format&fit=crop&w=900&q=85'},
 {id:6,name:'AMD Ryzen 7 7800X3D',category:'Процесори',price:18999,description:'Чудовий вибір для ігрової системи.',image:'https://images.unsplash.com/photo-1555617981-dac3880eac6e?auto=format&fit=crop&w=900&q=85'},
 {id:7,name:'Kingston Fury 32 GB DDR5',category:'Оперативна пам’ять',price:4299,description:'Комплект пам’яті для сучасного ПК.',image:'https://images.unsplash.com/photo-1562976540-1502c214c8c8?auto=format&fit=crop&w=900&q=85'},
 {id:8,name:'Samsung 990 EVO 1 TB',category:'SSD',price:3799,description:'Швидкий NVMe SSD для системи та ігор.',image:'https://images.unsplash.com/photo-1597872200969-2b65d56bd2c3?auto=format&fit=crop&w=900&q=85'},
 {id:9,name:'Corsair RM850e 850W',category:'Блоки живлення',price:5699,description:'Надійне живлення для продуктивного ПК.',image:'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=900&q=85'},
 {id:10,name:'Logitech G502 HERO',category:'Периферія',price:2499,description:'Точна ігрова миша з налаштуваннями.',image:'https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=900&q=85'}
])
const categories = computed(()=>['Усі категорії',...new Set(products.value.map(p=>p.category))])
const selectedCategory=ref('Усі категорії'), search=ref(''), sort=ref('default')
const filteredProducts=computed(()=>{let list=products.value.filter(p=>(selectedCategory.value==='Усі категорії'||p.category===selectedCategory.value)&&p.name.toLowerCase().includes(search.value.toLowerCase().trim()));if(sort.value==='asc')list=[...list].sort((a,b)=>a.price-b.price);if(sort.value==='desc')list=[...list].sort((a,b)=>b.price-a.price);return list})
const cart=ref([])
try { cart.value=JSON.parse(localStorage.getItem('technova-cart')||'[]') } catch { cart.value=[] }
watch(cart,val=>localStorage.setItem('technova-cart',JSON.stringify(val)),{deep:true})
const cartCount=computed(()=>cart.value.reduce((n,i)=>n+i.quantity,0)),cartTotal=computed(()=>cart.value.reduce((n,i)=>n+i.price*i.quantity,0))
function add(p){const item=cart.value.find(i=>i.id===p.id);if(item)item.quantity++;else cart.value.push({...p,quantity:1})}
function increase(id){const item=cart.value.find(i=>i.id===id);if(item)item.quantity++}
function decrease(id){const item=cart.value.find(i=>i.id===id);if(item){if(item.quantity>1)item.quantity--;else remove(id)}}
function remove(id){cart.value=cart.value.filter(i=>i.id!==id)}
function clearCart(){cart.value=[]}
</script>
<template>
<div class="app-shell">
<header class="topbar"><a class="brand" href="#"><span class="brand-mark">T</span> TechNova</a><nav><a href="#catalog">Каталог</a><a href="#about">Про магазин</a></nav><div class="header-cart">🛒 <span>Кошик</span><b>{{ cartCount }}</b></div></header>
<section class="hero"><div class="hero-copy"><span class="eyebrow">ТЕХНІКА ДЛЯ ТВОЇХ ІДЕЙ</span><h1>Збирай. Оновлюй.<br/><span>Грай на максимум.</span></h1><p>Комплектуючі та аксесуари для твого ідеального комп’ютера.</p><a href="#catalog" class="hero-button">Переглянути каталог <span>→</span></a></div><div class="hero-art"><img src="https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&w=1200&q=90" alt="Комп'ютерна техніка"/></div></section>
<main id="catalog" class="main-layout"><section class="catalog"><div class="catalog-heading"><div><span class="eyebrow">НАШ АСОРТИМЕНТ</span><h2>Каталог товарів</h2></div><span class="catalog-count">{{ filteredProducts.length }} товарів</span></div><div class="filters"><label class="search-box"><span>⌕</span><input v-model="search" placeholder="Знайти товар..."/></label><select v-model="selectedCategory"><option v-for="c in categories" :key="c">{{ c }}</option></select><select v-model="sort"><option value="default">Сортування</option><option value="asc">Ціна: дешевші</option><option value="desc">Ціна: дорожчі</option></select></div><div v-if="filteredProducts.length" class="product-grid"><ProductCard v-for="product in filteredProducts" :key="product.id" :product="product" @add="add"/></div><div v-else class="empty-search"><div>⌕</div><h3>Нічого не знайдено</h3><p>Спробуйте змінити запит або категорію.</p></div></section>
<aside class="cart-panel"><div class="cart-header"><div><span class="eyebrow">ВАШ ВИБІР</span><h2>Кошик <span class="cart-pill">{{ cartCount }}</span></h2></div><button v-if="cart.length" class="clear-btn" @click="clearCart">Очистити</button></div><div v-if="cart.length" class="cart-list"><CartItem v-for="item in cart" :key="item.id" :item="item" @increase="increase" @decrease="decrease" @remove="remove"/></div><div v-else class="empty-cart"><div class="empty-cart-icon">🛒</div><h3>Кошик поки порожній</h3><p>Додайте товари з каталогу — вони з’являться тут.</p></div><div class="cart-footer"><div class="total-row"><span>Разом</span><strong>{{ cartTotal.toLocaleString('uk-UA') }} ₴</strong></div><button class="checkout" :disabled="!cart.length" @click="cart.length && alert('Дякуємо! Це демонстраційний магазин.')">Оформити замовлення <span>→</span></button><p class="cart-note">Вартість товарів у кошику</p></div></aside></main>
<footer id="about"><div class="brand"><span class="brand-mark">T</span> TechNova</div><p>Магазин комп’ютерної техніки · Демонстраційний проєкт Vue 3</p><span>© 2026 TechNova</span></footer>
</div>
</template>
