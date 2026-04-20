// composables/useApi.js
export const useApi = () => {
  const config = useRuntimeConfig()
  const baseURL = config.public.apiBase

  // Store session ID di localStorage untuk persistence
  const getSessionId = () => {
    if (process.client) {
      const sessionId = localStorage.getItem('session_id')
      console.log('📖 Getting session ID from localStorage:', sessionId)
      return sessionId
    }
    return null
  }

  const setSessionId = (sessionId) => {
    if (process.client && sessionId) {
      localStorage.setItem('session_id', sessionId)
      console.log('💾 Session ID saved to localStorage:', sessionId)
      
      // Verify it's saved
      const saved = localStorage.getItem('session_id')
      if (saved === sessionId) {
        console.log('✅ Session ID verified in localStorage')
      } else {
        console.error('❌ FAILED to save session ID to localStorage!')
      }
    } else {
      console.warn('⚠️ setSessionId called but:', { 
        isClient: process.client, 
        hasSessionId: !!sessionId 
      })
    }
  }

  const clearSessionId = () => {
    if (process.client) {
      localStorage.removeItem('session_id')
      console.log('🗑️ Session ID cleared from localStorage')
    }
  }

  const request = async (endpoint, options = {}) => {
    const url = `${baseURL}${endpoint}`
    
    // Get session ID jika ada
    const sessionId = getSessionId()
    
    const defaultOptions = {
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
        ...options.headers
      }
    }

    // PENTING: Kirim session ID via custom header
    if (sessionId) {
      defaultOptions.headers['X-Session-ID'] = sessionId
      console.log('📤 Sending session ID in header:', sessionId)
    } else {
      console.log('📤 No session ID to send')
    }

    try {
      console.log('🌐 Making request to:', url)
      console.log('📋 Request options:', {
        method: options.method || 'GET',
        hasSessionId: !!sessionId,
        credentials: defaultOptions.credentials
      })
      
      const response = await fetch(url, {
        ...defaultOptions,
        ...options
      })

      console.log('📥 Response status:', response.status)

      // Handle empty response
      const contentType = response.headers.get('content-type')
      let data = null
      
      if (contentType && contentType.includes('application/json')) {
        data = await response.json()
        console.log('📥 Response data:', data)
      } else {
        const text = await response.text()
        console.log('📥 Response text:', text)
        if (text) {
          try {
            data = JSON.parse(text)
          } catch {
            data = { message: text }
          }
        }
      }

      // PENTING: Simpan session ID dari response jika ada
      if (data?.session_id) {
        console.log('🔑 Session ID found in response:', data.session_id)
        setSessionId(data.session_id)
      } else {
        console.log('⚠️ No session_id in response data')
      }

      if (!response.ok) {
        // Jika 401, clear session
        if (response.status === 401) {
          console.log('🔒 Unauthorized - clearing session')
          clearSessionId()
        }
        
        throw {
          status: response.status,
          message: data?.message || 'Terjadi kesalahan',
          errors: data?.errors || []
        }
      }

      return data
    } catch (error) {
      console.error('❌ API Error:', error)
      
      // Network error
      if (error instanceof TypeError) {
        throw {
          status: 0,
          message: 'Tidak dapat terhubung ke server. Pastikan backend berjalan.'
        }
      }
      
      // API error
      if (error.status) {
        throw error
      }
      
      // Unknown error
      throw {
        status: 500,
        message: 'Tidak dapat terhubung ke server'
      }
    }
  }

  return {
    // GET request
    get: (endpoint, options = {}) => request(endpoint, { 
      ...options, 
      method: 'GET' 
    }),
    
    // POST request
    post: (endpoint, body, options = {}) => request(endpoint, { 
      ...options, 
      method: 'POST',
      body: JSON.stringify(body)
    }),
    
    // PUT request
    put: (endpoint, body, options = {}) => request(endpoint, { 
      ...options, 
      method: 'PUT',
      body: JSON.stringify(body)
    }),
    
    // PATCH request
    patch: (endpoint, body, options = {}) => request(endpoint, { 
      ...options, 
      method: 'PATCH',
      body: JSON.stringify(body)
    }),
    
    // DELETE request
    delete: (endpoint, body = null, options = {}) => {
      const deleteOptions = { 
        ...options, 
        method: 'DELETE'
      }
      
      if (body) {
        deleteOptions.body = JSON.stringify(body)
      }
      
      return request(endpoint, deleteOptions)
    },
    
    // Helper functions
    clearSessionId,
    getSessionId,
    setSessionId
  }
}