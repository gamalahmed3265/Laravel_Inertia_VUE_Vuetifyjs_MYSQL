<script setup>
import { Link } from '@inertiajs/vue3';

</script>

<template>
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-indigo-600">ShopNow</h1>

      <nav class="hidden md:flex gap-6">
        <Link href="/" class="hover:text-indigo-600">Home</Link>
        <Link href="/shop" class="hover:text-indigo-600">Shop</Link>
        <Link href="/about" class="hover:text-indigo-600 font-semibold">
          About
        </Link>
        <Link href="/contact" class="hover:text-indigo-600">Contact</Link>
      </nav>

      <button
        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700"
      >
        Login
      </button>
    </div>
  </header>
</template>
