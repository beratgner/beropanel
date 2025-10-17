<template>
  <div 
    class="banner-component transition-all duration-200 hover:shadow-lg relative"
  >
    <!-- Banner Container -->
    <div 
      class="relative rounded-lg overflow-hidden w-full cursor-pointer"
      :style="{ 
        height: '120px',
        backgroundColor: data.backgroundColor || '#6B7280'
      }"
      @click="handleBannerClick"
    >
      <!-- Background Image (if exists) -->
      <img 
        v-if="data.image" 
        :src="data.image" 
        :alt="data.title"
        class="w-full h-full object-cover"
      />
      
      <!-- Content - her zaman görünür, overlay yok -->
      <div class="relative h-full flex flex-col justify-center p-6" :class="getTextAlignmentClass(data.textAlign)">
        <h2 
          class="font-bold leading-tight"
          :style="{ 
            fontSize: (data.titleSize || 24) + 'px',
            color: data.textColor || '#FFFFFF',
            fontStyle: data.fontStyle || 'normal',
            fontWeight: data.fontWeight || 600
          }"
        >
          {{ data.title || 'YENİ SEZON' }}
        </h2>
        <p 
          v-if="data.subtitle"
          class="mt-2 opacity-90"
          :style="{ 
            fontSize: (data.subtitleSize || 16) + 'px',
            color: data.textColor || '#FFFFFF',
            fontStyle: data.fontStyle || 'normal',
            fontWeight: data.fontWeight || 400
          }"
        >
          {{ data.subtitle }}
        </p>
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
  name: 'Banner',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'YENİ SEZON',
        subtitle: 'Koleksiyonu keşfedin',
        image: null,
        backgroundColor: '#6B7280',
        textColor: '#FFFFFF',
        titleSize: 24,
        subtitleSize: 16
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
    console.log('📄 Banner mounted:', this.data)
    console.log('📄 Image URL:', this.data.image)
  },
  methods: {
    handleBannerClick() {
      if (this.data.link && this.data.link.trim()) {
        window.open(this.data.link, '_blank')
      }
    },
    
    getTextAlignmentClass(alignment) {
      switch(alignment) {
        case 'left': return 'items-start text-left'
        case 'right': return 'items-end text-right'
        case 'center': 
        default: return 'items-center text-center'
      }
    }
  }
}
</script>

<style scoped>
.banner-component {
  transition: all 0.2s ease;
}

.banner-component:hover {
  transform: translateY(-2px);
}
</style>