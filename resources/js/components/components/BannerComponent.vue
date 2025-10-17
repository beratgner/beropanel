<template>
  <div class="banner-component w-full">
    <!-- Banner Container -->
    <div 
      class="relative w-full h-48 rounded-xl overflow-hidden shadow-lg"
      :style="{ 
        backgroundColor: data.backgroundColor || '#3B82F6'
      }"
    >
      <!-- Background Image -->
      <div 
        v-if="data.image" 
        class="absolute inset-0 bg-cover bg-center bg-no-repeat"
        :style="{ 
          backgroundImage: `url(${data.image})`
        }"
      ></div>
      
      <!-- Gradient Overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
      
      <!-- Content -->
      <div class="absolute inset-0 flex flex-col justify-end p-6">
        <div class="text-white">
          <h2 class="text-2xl font-bold mb-2 leading-tight">
            [[ data.title || 'Banner Title' ]]
          </h2>
          <p class="text-lg opacity-90 leading-relaxed">
            [[ data.subtitle || 'Banner subtitle goes here' ]]
          </p>
        </div>
      </div>
      
      <!-- Placeholder when no image -->
      <div 
        v-if="!data.image" 
        class="absolute inset-0 flex items-center justify-center"
      >
        <div class="text-center text-white/70">
          <svg class="w-16 h-16 mx-auto mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          <p class="text-sm font-medium">Upload an image</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BannerComponent',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Banner Title',
        subtitle: 'Banner subtitle goes here',
        image: null,
        backgroundColor: '#3B82F6'
      })
    }
  }
}
</script>

<style scoped>
.banner-component {
  min-height: 192px;
}

/* Smooth transitions for image loading */
.banner-component [style*="background-image"] {
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: all 0.3s ease;
}
</style>