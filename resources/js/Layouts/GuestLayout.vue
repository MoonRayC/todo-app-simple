<template>
  <div
    class="flex min-h-screen flex-col justify-center items-center relative"
    style="
      background-color: #FF8B8B;
      background-image: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3)), url('/images/bg-img.png');
      background-size: cover;
      background-position: center;
    "
  >
    <!-- Overlay for soft tint -->
    <div class="absolute inset-0 bg-pink-500 opacity-40"></div>

    <!-- Main container -->
    <div class="relative z-10 flex flex-col items-center w-full px-4 sm:px-6 lg:px-8">
      <!-- Form container -->
      <div class="w-full max-w-3xl bg-white/95 rounded-lg shadow-lg p-6 sm:p-8">
        <slot />
      </div>
    </div>
  </div>
</template>
