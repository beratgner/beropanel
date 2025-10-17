<template>
  <div class="triple-rectangle-component w-full">
    <!-- Component Title -->
    <div v-if="data.title" class="mb-4">
      <h2 class="text-xl font-bold text-gray-900 mb-1">[[ data.title ]]</h2>
      <p v-if="data.subtitle" class="text-gray-600 text-sm">[[ data.subtitle ]]</p>
    </div>
    
    <!-- Rectangles Grid -->
    <div class="grid grid-cols-3 gap-3">
      <div
        v-for="(block, index) in blocks"
        :key="index"
        class="rectangle-block relative h-24 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 border border-gray-200"
        :style="{ 
          backgroundImage: block.image ? `url(${block.image})` : 'none',
          backgroundColor: block.backgroundColor || '#F3F4F6'
        }"
      >
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/20 to-transparent"></div>
        
        <!-- Content -->
        <div class="absolute inset-0 flex flex-col justify-center items-center p-3">
          <div class="text-center">
            <h3 class="font-semibold text-gray-900 text-sm mb-1 leading-tight">
              [[ block.title || `Block ${index + 1}` ]]
            </h3>
            <p v-if="block.subtitle" class="text-gray-600 text-xs leading-relaxed">
              [[ block.subtitle ]]
            </p>
          </div>
        </div>
        
        <!-- Placeholder when no image -->
        <div 
          v-if="!block.image" 
          class="absolute inset-0 flex items-center justify-center"
        >
          <div class="text-center text-gray-400">
            <svg class="w-6 h-6 mx-auto mb-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <p class="text-xs font-medium">Upload</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TripleRectangleComponent',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Categories',
        subtitle: 'Browse by category',
        blocks: [
          {
            title: 'Category 1',
            subtitle: 'Description',
            image: null,
            backgroundColor: '#3B82F6'
          },
          {
            title: 'Category 2',
            subtitle: 'Description',
            image: null,
            backgroundColor: '#10B981'
          },
          {
            title: 'Category 3',
            subtitle: 'Description',
            image: null,
            backgroundColor: '#F59E0B'
          }
        ]
      })
    }
  },
  computed: {
    blocks() {
      return this.data.blocks || []
    }
  }
}
</script>

<style scoped>
.rectangle-block {
  min-height: 96px;
  transition: all 0.3s ease;
}

.rectangle-block:hover {
  transform: translateY(-1px);
}

.rectangle-block [style*="background-image"] {
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: all 0.3s ease;
}

/* Content positioning for better readability */
.rectangle-block .text-center {
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
</style>
