
<script setup>

    defineProps({
        user : String
    })


</script>

<template>
  <Head :title=" `${$page.component}`"/>

  <!-- About Section -->
  <section class="max-w-7xl mx-auto px-4 py-20 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h2 class="text-4xl md:text-5xl font-bold mb-6">About ShopNow</h2>
      <h2 class="text-4xl md:text-5xl font-bold mb-6">{{user}}</h2>
      <p class="mb-6 text-lg opacity-90">ShopNow is your ultimate online shopping destination, providing top-quality products, unbeatable deals, and fast delivery. We aim to make your shopping experience enjoyable, convenient, and secure.</p>
      <p class="mb-6 text-lg opacity-90">Our mission is to connect customers with the best products worldwide while offering exceptional customer service. We believe shopping should be easy, fast, and fun.</p>
      <button class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700">Shop Now</button>
    </div>
    <div>
      <img src="https://images.unsplash.com/photo-1506619216599-9d16e3b81b8e" class="rounded-2xl shadow-lg" alt="About ShopNow" />
    </div>
  </section>

  <!-- Team Section -->
  <section class="bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-4">
      <h3 class="text-3xl font-bold mb-10 text-center">Meet Our Team</h3>
      <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">

        <div class="bg-white rounded-xl shadow p-6 text-center">
          <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e" class="w-24 h-24 mx-auto rounded-full mb-4" alt="Team Member" />
          <h4 class="font-semibold">Alice Johnson</h4>
          <p class="text-sm text-gray-500">CEO</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center">
          <img src="https://images.unsplash.com/photo-1595152772835-219674b2a8a1" class="w-24 h-24 mx-auto rounded-full mb-4" alt="Team Member" />
          <h4 class="font-semibold">Michael Lee</h4>
          <p class="text-sm text-gray-500">CTO</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2" class="w-24 h-24 mx-auto rounded-full mb-4" alt="Team Member" />
          <h4 class="font-semibold">Sara Kim</h4>
          <p class="text-sm text-gray-500">Marketing Head</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 text-center">
          <img src="https://images.unsplash.com/photo-1603415526960-f1b0fa1f88c9" class="w-24 h-24 mx-auto rounded-full mb-4" alt="Team Member" />
          <h4 class="font-semibold">David Smith</h4>
          <p class="text-sm text-gray-500">Customer Support</p>
        </div>

      </div>
    </div>
  </section>

  <!-- Mission Section -->
  <section class="max-w-7xl mx-auto px-4 py-20 text-center">
    <h3 class="text-3xl font-bold mb-6">Our Mission</h3>
    <p class="text-lg opacity-90 max-w-2xl mx-auto">We are dedicated to providing our customers with the best products, exceptional service, and an enjoyable shopping experience. Your satisfaction is our top priority, and we constantly strive to innovate and improve.</p>
  </section>

</template>
