<template>
  <div class="triple-banner-component transition-all duration-200 hover:shadow-lg">
    <div class="grid grid-cols-3 gap-2">
      <div 
        v-for="(banner, index) in data.banners"
        :key="index"
        class="relative rounded-lg overflow-hidden cursor-pointer hover:opacity-90 transition-opacity"
        :style="{ 
          backgroundColor: banner.backgroundColor || '#1F2937',
          aspectRatio: '1/1'
        }"
        @click="handleBannerClick(banner)"
      >
        <!-- Text Content Only -->
        <div class="absolute inset-0 flex items-center justify-center">
          <div class="text-center text-white p-3">
            <h4 class="text-sm font-bold mb-1">{{ banner.title || `Banner ${index + 1}` }}</h4>
            <p v-if="banner.subtitle" class="text-xs opacity-90">{{ banner.subtitle }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TripleBanner',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        banners: [
          { title: 'Banner 1', subtitle: 'Alt başlık 1' },
          { title: 'Banner 2', subtitle: 'Alt başlık 2' },
          { title: 'Banner 3', subtitle: 'Alt başlık 3' }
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
  methods: {
    handleBannerClick(banner) {
      if (banner.link && banner.link.trim()) {
        window.open(banner.link, '_blank')
      }
    }
  }
}
</script>

<style scoped>
.triple-banner-component {
  transition: all 0.2s ease;
}

.triple-banner-component:hover {
  transform: translateY(-2px);
}
</style>