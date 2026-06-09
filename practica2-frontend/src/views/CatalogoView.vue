<script setup>
import { ref, watch, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import { useCarritoStore } from '../stores/carrito'
import { useFiltros } from '../composables/useFiltros' // Importamos el composable

// Importamos los dos componentes nuevos que acabas de crear
import FiltrosPanel from '../components/FiltrosPanel.vue'
import PaginacionNav from '../components/PaginacionNav.vue'

const route = useRoute()
const { filtros } = useFiltros() // Extraemos los filtros
const carrito = useCarritoStore() // Activamos el carrito

// Ahora el resultado guarda los datos y la "meta" (paginación)
const resultado = ref({ data: [], meta: {} }) 
const categorias = ref([])
const cargando = ref(false)

// Cargamos categorías
onMounted(async () => {
  try {
    const token = localStorage.getItem('token'); // Ojo: pon el nombre exacto con el que guardas tu token
    
    // Se la enviamos al cadenero de Laravel
    const resCat = await axios.get('http://localhost:8000/api/v1/categorias', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    categorias.value = resCat.data.data
  } catch (error) {
    console.error('Error al cargar categorías:', error)
  }
})

// Nueva función de carga que envía los filtros a Laravel
const cargarProductos = async () => {
  cargando.value = true 
  try {
    const token = localStorage.getItem('token'); 
    
    const { data } = await axios.get('http://localhost:8000/api/v1/productos', {
      headers: {
        Authorization: `Bearer ${token}`
      },
      params: {
        busqueda:     filtros.busqueda, 
        categoria_id: filtros.categoria_id, 
        precio_min:   filtros.precio_min, 
        precio_max:   filtros.precio_max, 
        page:         filtros.pagina, // Laravel espera 'page' para la paginación
      }
    })
    resultado.value = data // Guardamos la respuesta completa (data + meta)
  } catch (error) {
    console.error("Error cargando productos:", error)
  } finally {
    cargando.value = false 
  }
}

// Magia: Recargar productos automáticamente cuando cambien los filtros o la URL
watch(() => route.query, cargarProductos, { immediate: true }) 
</script>

<template>
  <div style="padding: 30px; max-width: 1000px; margin: 0 auto;">
    <h2>Catálogo de Productos</h2>
    
    <FiltrosPanel :filtros="filtros" :categorias="categorias" />

    <div v-if="cargando" style="text-align: center; padding: 40px; font-size: 1.2rem; color: #666;">
      ⏳ Cargando productos...
    </div>

    <div v-else>
      <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        
        <div v-for="producto in resultado.data" :key="producto.id" style="border: 1px solid #ddd; padding: 15px; border-radius: 8px; width: 250px; background: white; display: flex; flex-direction: column;">
          
          <div style="height: 150px; display: flex; justify-content: center; align-items: center; overflow: hidden; margin-bottom: 15px; border-radius: 4px; background: #f8f9fa;">
            <img 
              v-if="producto.imagen_url"
              :src="producto.imagen_url" 
              :alt="producto.nombre" 
              style="max-width: 100%; max-height: 100%; object-fit: contain;"
              @error="e => { e.target.onerror = null; e.target.style.display = 'none'; e.target.nextElementSibling.style.display = 'block'; }" 
            />
            <span v-if="producto.imagen_url" style="display: none; color: #999;">Imagen no disponible</span>
            
            <span v-else style="color: #999; font-weight: bold;">Sin Imagen</span>
          </div>

          <h3 style="margin-top: 0;">{{ producto.nombre }}</h3>
          <p style="font-size: 1.2rem; font-weight: bold;">${{ producto.precio }}</p>
          <router-link :to="`/catalogo/${producto.id}`" style="display: block; margin-bottom: 15px; color: #007bff; text-decoration: none;">Ver detalles →</router-link>
          
          <button @click="carrito.agregar(producto)" style="width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: auto;">
            <template v-if="carrito.cantidadDeProducto(producto.id) > 0">
              En carrito ({{ carrito.cantidadDeProducto(producto.id) }})
            </template>
            <template v-else>
              Agregar al carrito
            </template>
          </button>
        </div>
        
        <div v-if="resultado.data && resultado.data.length === 0" style="color: gray; font-style: italic;">
          No se encontraron productos con esa búsqueda.
        </div>
      </div>

      <PaginacionNav 
        :meta="resultado.meta" 
        @cambio-pagina="filtros.pagina = $event" 
      />
    </div>
    
  </div>
</template>