<script setup lang="ts">
import Footer from '../components/Footer.vue';
import Header from '../components/Header.vue';


</script>

<template>
  <Head>
    <title>My app</title>
  </Head>

  <div class="min-h-screen flex flex-col">
    <Header />

    <!-- Body -->
    <main class="flex-1">
      <slot />
    </main>

    <Footer />
  </div>
</template>
