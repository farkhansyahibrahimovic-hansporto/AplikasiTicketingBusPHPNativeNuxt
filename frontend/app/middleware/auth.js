// middleware/auth.js
export default defineNuxtRouteMiddleware(async (to, from) => {
  const { checkAuth, isLoggedIn } = useAuth()

  console.log('🛡️ Auth Middleware - Checking auth for:', to.path)

  // Check authentication
  await checkAuth()

  console.log('🛡️ Auth Middleware - isLoggedIn:', isLoggedIn.value)

  // Jika belum login, redirect ke login
  if (!isLoggedIn.value) {
    console.log('❌ Not logged in, redirecting to /login')
    return navigateTo('/login')
  }

  console.log('✅ User access granted')
})