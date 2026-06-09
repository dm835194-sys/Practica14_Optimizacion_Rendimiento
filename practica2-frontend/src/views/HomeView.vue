<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const ultimosProductos = ref([])

onMounted(async () => {
  try {
    const res = await axios.get('http://localhost:8000/api/v1/productos')
    // Extraemos solo los últimos 3 productos del arreglo [cite: 171]
    ultimosProductos.value = res.data.slice(-3)
  } catch (error) {
    console.error('Error al cargar los productos:', error)
  }
})
</script>

<template>
  <div>
    <section style="background: #eef; padding: 50px; text-align: center;">
      <h1 style="font-size: 2.5rem;">Bienvenido a nuestra Tienda</h1>
      <p style="margin-bottom: 20px;">Encuentra los mejores equipos de red y tecnología.</p>
      <router-link to="/catalogo" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">Ver Catálogo Completo</router-link>
    </section>

    <h2 style="text-align: center; margin-top: 40px;">Últimos Productos Agregados</h2>
    <div style="display: flex; gap: 20px; justify-content: center; padding: 20px; flex-wrap: wrap;">
      <div v-for="producto in ultimosProductos" :key="producto.id" style="border: 1px solid #ccc; padding: 15px; border-radius: 8px; width: 250px; background: white;">
        <h3 style="margin-top: 0;">{{ producto.nombre }}</h3>
        <p style="font-size: 1.2rem; font-weight: bold; color: #28a745;">${{ producto.precio }}</p>
        <router-link :to="`/catalogo/${producto.id}`" style="color: #007bff;">Ver Detalle</router-link>
      </div>
    </div>
  </div>
</template>