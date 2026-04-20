<script setup>
definePageMeta({ middleware: 'auth' })

const config = useRuntimeConfig()
const tiket = await $fetch(`${config.public.apiBase}/tiket/user.php`, {
  credentials: 'include'
})
</script>

<template>
  <TiketCard v-for="t in tiket" :key="t.kode_tiket" :data="t" />
</template>
