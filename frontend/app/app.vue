<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>

<script setup>
// Auto check authentication on app load
const { checkAuth } = useAuth()

onMounted(async () => {
  await checkAuth()
})
</script>