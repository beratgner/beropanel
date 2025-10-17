<template>
  <div 
    class="image-banner-component transition-all duration-200 hover:shadow-lg relative"
  >
    <!-- Banner Container -->
    <div 
      class="relative rounded-lg overflow-hidden w-full"
      :style="{ 
        backgroundColor: '#E5E7EB',
        height: '120px'
      }"
      @click="handleBannerClick"
    >
      <!-- Background Image -->
      <img 
        v-if="data.image" 
        :src="data.image" 
        alt="Banner Image"
        class="w-full h-full object-cover"
      />
      
      <!-- Placeholder when no image -->
      <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
        <div class="text-center text-gray-400">
          <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
          </svg>
          <p class="text-sm">Görsel ekleyin</p>
        </div>
      </div>
    </div>
    
    <!-- Selection Indicator -->
    <div v-if="isSelected" class="absolute -top-2 -right-2 w-6 h-6 bg-purple-500 rounded-full flex items-center justify-center">
      <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
      </svg>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ImageBanner',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        image: null
      })
    },
    componentId: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      // isSelected removed - will be computed
    }
  },
  computed: {
    isSelected() {
      // Check if this component is selected by parent
      const parent = this.$parent
      if (!parent || !parent.selectedComponent) return false
      return parent.selectedComponent.id === this.componentId
    }
  },
  mounted() {
    console.log('🖼️ ImageBanner mounted:', this.data)
    console.log('🖼️ Image URL:', this.data.image)
  },
  methods: {
    handleBannerClick() {
      if (this.data.link && this.data.link.trim()) {
        window.open(this.data.link, '_blank')
      }
    }
  }
}
</script>

<style scoped>
.image-banner-component {
  transition: all 0.2s ease;
}

.image-banner-component:hover {
  transform: translateY(-2px);
}
</style>
