<template>
  <div class="category-block-component w-full">
    <!-- Component Title -->
    <div v-if="data.title" class="mb-4">
      <h2 class="text-xl font-bold text-gray-900 mb-1">[[ data.title ]]</h2>
      <p v-if="data.subtitle" class="text-gray-600 text-sm">[[ data.subtitle ]]</p>
    </div>
    
    <!-- Categories Grid -->
    <div :class="gridClasses">
      <div
        v-for="(category, index) in categories"
        :key="index"
        class="category-block bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100"
      >
        <!-- Category Image -->
        <div 
          class="category-image relative h-20 w-full"
          :style="{ 
            backgroundImage: category.image ? `url(${category.image})` : 'none',
            backgroundColor: category.backgroundColor || '#F3F4F6'
          }"
        >
          <!-- Placeholder when no image -->
          <div 
            v-if="!category.image" 
            class="absolute inset-0 flex items-center justify-center"
          >
            <div class="text-center text-gray-400">
              <svg class="w-6 h-6 mx-auto mb-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
              <p class="text-xs font-medium">Upload</p>
            </div>
          </div>
        </div>
        
        <!-- Category Info -->
        <div class="p-3">
          <h3 class="font-semibold text-gray-900 text-sm mb-1 leading-tight">
            [[ category.title || `Category ${index + 1}` ]]
          </h3>
          <p v-if="category.subtitle" class="text-gray-600 text-xs leading-relaxed">
            [[ category.subtitle ]]
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CategoryBlockComponent',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Categories',
        subtitle: 'Browse by category',
        gridSize: '2x2',
        categories: [
          {
            title: 'Category 1',
            subtitle: 'Category description',
            image: null,
            backgroundColor: '#3B82F6'
          },
          {
            title: 'Category 2',
            subtitle: 'Category description',
            image: null,
            backgroundColor: '#10B981'
          },
          {
            title: 'Category 3',
            subtitle: 'Category description',
            image: null,
            backgroundColor: '#F59E0B'
          },
          {
            title: 'Category 4',
            subtitle: 'Category description',
            image: null,
            backgroundColor: '#EF4444'
          }
        ]
      })
    }
  },
  computed: {
    categories() {
      return this.data.categories || []
    },
    gridClasses() {
      const size = this.data.gridSize || '2x2'
      const classes = {
        '2x2': 'grid grid-cols-2 gap-4',
        '3x3': 'grid grid-cols-3 gap-3',
        '4x4': 'grid grid-cols-4 gap-2'
      }
      return classes[size] || classes['2x2']
    }
  }
}
</script>

<style scoped>
.category-block {
  transition: all 0.3s ease;
}

.category-block:hover {
  transform: translateY(-2px);
}

.category-image [style*="background-image"] {
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: all 0.3s ease;
}

/* Responsive adjustments for different grid sizes */
.grid-cols-2 .category-block {
  min-height: 160px;
}

.grid-cols-3 .category-block {
  min-height: 140px;
}

.grid-cols-4 .category-block {
  min-height: 120px;
}
</style>
