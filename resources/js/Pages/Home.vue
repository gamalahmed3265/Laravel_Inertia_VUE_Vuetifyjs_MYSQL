<script setup>
import Layout from "@/layouts/Layout.vue";


defineOptions({
    Layout:Layout
})

</script>
<template>
    <!-- <Layout> -->
          <Head :title=" `${$page.component}`"/>

        <!-- Hero Section -->
        <section
            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white"
        >
            <div
                class="max-w-7xl mx-auto px-4 py-20 grid md:grid-cols-2 gap-10 items-center"
            >
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold mb-4">
                        Discover Amazing Products
                    </h2>
                    <p class="mb-6 text-lg opacity-90">
                        Shop the best products with exclusive deals and fast
                        delivery.
                    </p>
                    <button
                        class="bg-white text-indigo-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100"
                    >
                        Shop Now
                    </button>
                </div>
                <div class="hidden md:block">
                    <img
                        src="https://images.unsplash.com/photo-1523275335684-37898b6baf30"
                        class="rounded-2xl shadow-lg"
                        alt="Product"
                    />
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="max-w-7xl mx-auto px-4 py-16">
            <h3 class="text-3xl font-bold mb-10 text-center">
                Shop by Category
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div
                    class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center"
                >
                    Electronics
                </div>
                <div
                    class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center"
                >
                    Fashion
                </div>
                <div
                    class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center"
                >
                    Home
                </div>
                <div
                    class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 text-center"
                >
                    Accessories
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="bg-gray-100 py-16">
            <div class="max-w-7xl mx-auto px-4">
                <h3 class="text-3xl font-bold mb-10 text-center">
                    Featured Products
                </h3>
                <div
                    class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"
                >
                    <!-- Product Card -->
                    <div
                        class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9"
                            class="h-48 w-full object-cover"
                        />
                        <div class="p-4">
                            <h4 class="font-semibold">Smart Watch</h4>
                            <p class="text-indigo-600 font-bold mt-2">$99</p>
                            <button
                                class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1503602642458-232111445657"
                            class="h-48 w-full object-cover"
                        />
                        <div class="p-4">
                            <h4 class="font-semibold">Headphones</h4>
                            <p class="text-indigo-600 font-bold mt-2">$79</p>
                            <button
                                class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f"
                            class="h-48 w-full object-cover"
                        />
                        <div class="p-4">
                            <h4 class="font-semibold">Camera</h4>
                            <p class="text-indigo-600 font-bold mt-2">$299</p>
                            <button
                                class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden"
                    >
                        <img
                            src="https://images.unsplash.com/photo-1542291026-7eec264c27ff"
                            class="h-48 w-full object-cover"
                        />
                        <div class="p-4">
                            <h4 class="font-semibold">Sneakers</h4>
                            <p class="text-indigo-600 font-bold mt-2">$120</p>
                            <button
                                class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="max-w-7xl mx-auto px-4 py-16">
            <div class="bg-indigo-600 rounded-2xl p-10 text-white text-center">
                <h3 class="text-3xl font-bold mb-4">Subscribe for Offers</h3>
                <p class="mb-6 opacity-90">
                    Get updates about new products and special discounts
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <input
                        type="email"
                        placeholder="Your email"
                        class="px-4 py-3 rounded-lg text-gray-800 w-full sm:w-72"
                    />
                    <button
                        class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100"
                    >
                        Subscribe
                    </button>
                </div>
            </div>
        </section>
    <!-- </Layout> -->
</template>
