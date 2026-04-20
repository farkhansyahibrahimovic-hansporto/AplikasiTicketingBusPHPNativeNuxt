// middleware/guest.js
export default defineNuxtRouteMiddleware(async (to, from) => {
  const { checkAuth, isLoggedIn, isAdmin } = useAuth()

  console.log('🛡️ Guest Middleware - Path:', to.path)
  console.log('🛡️ Guest Middleware - From:', from.path)

  // PENTING: Jangan check auth di server-side
  if (process.server) {
    console.log('⏭️ Guest Middleware - Skipped (server-side)')
    return
  }

  // PENTING: Hanya check auth SEKALI saat pertama kali masuk halaman
  // Jangan check lagi saat redirect setelah login
  const hasChecked = useState('guest-middleware-checked', () => false)
  
  if (!hasChecked.value) {
    console.log('🔍 Guest Middleware - Checking auth (first time)...')
    await checkAuth()
    hasChecked.value = true
  } else {
    console.log('⏭️ Guest Middleware - Skipped (already checked)')
  }

  console.log('🛡️ Guest Middleware - isLoggedIn:', isLoggedIn.value)
  console.log('🛡️ Guest Middleware - isAdmin:', isAdmin.value)

  // Jika sudah login, redirect sesuai role
  if (isLoggedIn.value) {
    // Reset flag untuk next navigation
    hasChecked.value = false
    
    if (isAdmin.value) {
      console.log('✅ Already logged in as admin, redirecting to /admin')
      return navigateTo('/admin', { replace: true })
    } else {
      console.log('✅ Already logged in as customer, redirecting to /')
      return navigateTo('/', { replace: true })
    }
  }

  console.log('✅ Guest access granted')
})