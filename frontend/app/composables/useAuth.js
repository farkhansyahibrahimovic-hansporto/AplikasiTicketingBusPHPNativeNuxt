// composables/useAuth.js
export const useAuth = () => {
  const user = useState('user', () => null)
  const loading = useState('authLoading', () => false)
  const api = useApi()

  // Check if user is admin
  const isAdmin = computed(() => {
    return user.value && user.value.role === 'admin'
  })

  // Check if user is logged in
  const isLoggedIn = computed(() => {
    return user.value !== null
  })

  // Check session
  const checkAuth = async () => {
    try {
      loading.value = true
      console.log('🔐 Checking auth...')
      
      const response = await api.get('/auth/check.php')
      
      console.log('✅ Auth check response:', response)
      
      if (response.success) {
        user.value = response.data
        console.log('👤 User set:', user.value)
        return true
      }
      
      user.value = null
      console.log('❌ No active session')
      return false
    } catch (error) {
      console.log('❌ Auth check failed:', error)
      user.value = null
      return false
    } finally {
      loading.value = false
    }
  }

  // Register
  const register = async (userData) => {
    try {
      loading.value = true
      console.log('📝 Registering user...')
      
      const response = await api.post('/auth/register.php', userData)
      
      console.log('✅ Register success:', response)
      return { success: true, data: response }
    } catch (error) {
      console.log('❌ Register failed:', error)
      return { success: false, error }
    } finally {
      loading.value = false
    }
  }

  // Login (pelanggan)
  const login = async (credentials) => {
    try {
      loading.value = true
      console.log('🔑 Logging in as customer...')
      console.log('📤 Sending credentials:', { email: credentials.email })
      
      const response = await api.post('/auth/login.php', credentials)
      
      console.log('📥 Login response received:', response)
      console.log('📥 Session ID in response:', response.session_id)
      
      if (response.success) {
        // PENTING: Cek apakah session_id ada di response
        if (!response.session_id) {
          console.error('⚠️ WARNING: No session_id in login response!')
        } else {
          console.log('✅ Session ID received:', response.session_id)
        }
        
        user.value = response.data
        console.log('👤 User set:', user.value)
        
        // Verify session tersimpan
        const storedSessionId = localStorage.getItem('session_id')
        console.log('💾 Session ID in localStorage:', storedSessionId)
        
        if (!storedSessionId) {
          console.error('❌ CRITICAL: Session ID not saved to localStorage!')
        }
      }
      
      return { success: true, data: response }
    } catch (error) {
      console.log('❌ Login failed:', error)
      return { success: false, error }
    } finally {
      loading.value = false
    }
  }

  // Login admin
  const adminLogin = async (credentials) => {
    try {
      loading.value = true
      console.log('🔑 Logging in as admin...')
      
      const response = await api.post('/auth/admin-login.php', credentials)
      
      console.log('✅ Admin login success:', response)
      console.log('📥 Session ID in response:', response.session_id)
      
      if (response.success) {
        if (!response.session_id) {
          console.error('⚠️ WARNING: No session_id in admin login response!')
        }
        
        user.value = response.data
        console.log('👤 Admin user set:', user.value)
      }
      
      return { success: true, data: response }
    } catch (error) {
      console.log('❌ Admin login failed:', error)
      return { success: false, error }
    } finally {
      loading.value = false
    }
  }

  // Logout
  const logout = async () => {
    try {
      loading.value = true
      console.log('🚪 Logging out...')
      
      await api.post('/auth/logout.php')
      
      user.value = null
      console.log('✅ Logout success')
      
      return { success: true }
    } catch (error) {
      console.log('❌ Logout failed:', error)
      // Even if API fails, clear user state
      user.value = null
      return { success: true }
    } finally {
      loading.value = false
    }
  }

  return {
    user,
    loading,
    checkAuth,
    register,
    login,
    adminLogin,
    logout,
    isAdmin,
    isLoggedIn
  }
}