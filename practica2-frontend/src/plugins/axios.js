// src/plugins/axios.js
import axios from 'axios'
import router from '../router' // Importamos el router para poder redirigir

const API_VERSION = import.meta.env.VITE_API_VERSION || 'v1';

// 1. Creamos la instancia de Axios con la URL base dinámica
const api = axios.create({
  baseURL: `http://localhost:8000/api/${API_VERSION}`,
});

// 2. Aplicamos el interceptor de peticiones a nuestra instancia 'api'
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// 3. Aplicamos el interceptor de respuestas a nuestra instancia 'api'
api.interceptors.response.use(
  res => res,
  err => {
    if (err.response?.status === 401) {
      localStorage.removeItem('token')
      router.push('/login')
    }
    return Promise.reject(err)
  }
)

// 4. Exportamos la instancia configurada
export default api