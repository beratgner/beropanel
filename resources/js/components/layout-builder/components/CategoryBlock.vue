<template>
  <div 
    class="category-block-component cursor-pointer transition-all duration-200 hover:shadow-lg relative"
    :class="{ 'ring-2 ring-purple-500': isSelected }"
  >
    <!-- Title -->
    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ data.title || 'Kategoriler' }}</h3>
    
    <!-- Category Grid -->
    <div class="grid gap-4" :class="getGridClass()">
      <div 
        v-for="(category, index) in data.categories"
        :key="index"
        class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow text-center cursor-pointer"
        @click="handleCategoryClick(category)"
      >
        <!-- Category Image -->
        <div class="bg-gray-100 rounded-lg overflow-hidden mb-3" style="width: 100px; height: 100px;">
          <img 
            v-if="category.image" 
            :src="category.image" 
            :alt="category.name"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
            <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
            </svg>
          </div>
        </div>
        
        <!-- Category Name -->
        <h4 class="font-medium text-gray-900 text-sm">{{ category.name }}</h4>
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
  name: 'CategoryBlock',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Kategoriler',
        categories: []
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
    handleCategoryClick(category) {
      if (category.link && category.link.trim()) {
        window.open(category.link, '_blank')
      }
    },
    
    getGridClass() {
      const categoryCount = this.data.categories?.length || 0
      if (categoryCount <= 4) return 'grid-cols-2'
      if (categoryCount <= 9) return 'grid-cols-3'
      return 'grid-cols-4'
    }
  }
}
</script>

<style scoped>
.category-block-component {
  transition: all 0.2s ease;
}

.category-block-component:hover {
  transform: translateY(-2px);
}
</style>
