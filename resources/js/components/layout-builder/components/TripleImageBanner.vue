<template>
  <div class="triple-image-banner-component transition-all duration-200 hover:shadow-lg">
    <div class="grid grid-cols-3 gap-2">
      <div 
        v-for="(banner, index) in data.banners"
        :key="index"
        class="relative rounded-lg overflow-hidden"
        style="width: 100px; height: 100px;"
      >
        <!-- Image Only -->
        <div class="w-full h-full bg-gray-100">
          <img 
            v-if="banner.image" 
            :src="banner.image" 
            :alt="banner.title || `Banner ${index + 1}`"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
            <div class="text-center text-gray-400">
              <svg class="w-8 h-8 mx-auto mb-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
              </svg>
              <p class="text-xs">No image</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TripleImageBanner',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        banners: [
          { image: null },
          { image: null },
          { image: null }
        ]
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
  watch: {
    data: {
      handler(newData) {
        this.$emit('update-component', this.componentId, newData)
      },
      deep: true
    }
  },
  methods: {
  }
}
</script>

<style scoped>
.triple-image-banner-component {
  font-family: 'Inter', sans-serif;
}
</style>
