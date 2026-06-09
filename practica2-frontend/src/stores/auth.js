// src/stores/auth.js
import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    // Agrega esta nueva línea para los permisos iniciales:
    permisos: { crear: false, editar: false, eliminar: false }
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
  },
  actions: {
    async register(data) {
      // ✅ Actualizado a /api/v1/register
      const response = await axios.post('http://localhost:8000/api/v1/register', data)
      this.token = response.data.token
      this.user = response.data.user
      // Guardamos los permisos con validación
      this.permisos = response.data.user?.permisos || response.data.permisos || { crear: false, editar: false, eliminar: false }
      localStorage.setItem('token', response.data.token)
    },
    async login(credentials) {
      // ✅ Actualizado a /api/v1/login
      const response = await axios.post('http://localhost:8000/api/v1/login', credentials)
      this.token = response.data.token
      this.user = response.data.user
      // Guardamos los permisos con validación
      this.permisos = response.data.user?.permisos || response.data.permisos || { crear: false, editar: false, eliminar: false }
      localStorage.setItem('token', response.data.token)
    },
    async logout() {
      try {
        // ✅ Actualizado a /api/v1/logout
        await axios.post('http://localhost:8000/api/v1/logout', {}, {
          headers: { Authorization: `Bearer ${this.token}` }
        })
      } catch (error) {
        console.error("Error al cerrar sesión", error)
      } finally {
        this.token = null
        this.user = null
        // Limpiamos los permisos al salir
        this.permisos = { crear: false, editar: false, eliminar: false }
        localStorage.removeItem('token')
      }
    },
    async fetchUser() {
      try {
        // ✅ Actualizado a /api/v1/me
        const response = await axios.get('http://localhost:8000/api/v1/me')
        this.user = response.data
        // Guardamos los permisos que nos envía Laravel con su valor por defecto de seguridad
        this.permisos = response.data.permisos || { crear: false, editar: false, eliminar: false }
      } catch (error) {
        // Si el token ya expiró o es inválido, limpiamos la sesión
        this.token = null
        this.user = null
        this.permisos = { crear: false, editar: false, eliminar: false }
        localStorage.removeItem('token')
      }
    }
  }
})
