// middleware/admin.js
export default defineNuxtRouteMiddleware(async (to, from) => {
  const { checkAuth, isLoggedIn, isAdmin } = useAuth()

  console.log('🛡️ Admin Middleware - Checking auth for:', to.path)

  // Check authentication
  await checkAuth()

  console.log('🛡️ Admin Middleware - isLoggedIn:', isLoggedIn.value)
  console.log('🛡️ Admin Middleware - isAdmin:', isAdmin.value)

  // Jika belum login, redirect ke admin login
  if (!isLoggedIn.value) {
    console.log('❌ Not logged in, redirecting to /admin/login')
    return navigateTo('/admin/login')
  }

  // Jika bukan admin, redirect ke homepage
  if (!isAdmin.value) {
    console.log('❌ Not admin, redirecting to /')
    return navigateTo('/')
  }

  console.log('✅ Admin access granted')
})