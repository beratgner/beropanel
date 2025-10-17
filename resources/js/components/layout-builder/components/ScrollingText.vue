<template>
  <div class="scrolling-text-component transition-all duration-200 hover:shadow-lg relative">
    <!-- Scrolling Text Container -->
    <div 
      class="relative overflow-hidden rounded-lg cursor-pointer"
      :style="{ 
        backgroundColor: data.backgroundColor || '#3B82F6',
        height: (data.height || 60) + 'px'
      }"
      @click="handleTextClick"
    >
      <!-- Scrolling Text Wrapper -->
      <div 
        class="scrolling-wrapper"
        :style="{ 
          animationDuration: `${data.speed || 10}s`
        }"
      >
        <!-- Scrolling Text -->
        <div 
          class="scrolling-text"
          :style="{
            fontSize: (data.fontSize || 16) + 'px',
            color: data.textColor || '#FFFFFF',
            fontWeight: data.fontWeight || 'bold'
          }"
        >
          {{ data.text || '🎉 Özel Fırsatlar! Hemen Keşfedin! 🎉' }}
        </div>
        <!-- Duplicate for seamless loop -->
        <div 
          class="scrolling-text"
          :style="{
            fontSize: (data.fontSize || 16) + 'px',
            color: data.textColor || '#FFFFFF',
            fontWeight: data.fontWeight || 'bold'
          }"
        >
          {{ data.text || '🎉 Özel Fırsatlar! Hemen Keşfedin! 🎉' }}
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
  name: 'ScrollingText',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        text: '🎉 Özel Fırsatlar! Hemen Keşfedin! 🎉',
        backgroundColor: '#3B82F6',
        link: '',
        speed: 10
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
    handleTextClick() {
      if (this.data.link && this.data.link.trim()) {
        window.open(this.data.link, '_blank')
      }
    }
  }
}
</script>

<style scoped>
.scrolling-wrapper {
  display: flex;
  animation: scroll linear infinite;
  height: 100%;
}

.scrolling-text {
  display: flex;
  align-items: center;
  white-space: nowrap;
  color: white;
  font-weight: 600;
  font-size: 1.125rem;
  padding: 0 2rem;
  flex-shrink: 0;
}

@keyframes scroll {
  0% {
    transform: translateX(100%);
  }
  100% {
    transform: translateX(-100%);
  }
}

.scrolling-text-component {
  transition: all 0.2s ease;
}
</style>
