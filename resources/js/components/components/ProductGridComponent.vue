<template>
  <div class="product-grid-component w-full">
    <!-- Grid Title -->
    <div v-if="data.title" class="mb-4">
      <h2 class="text-xl font-bold text-gray-900 mb-1">[[ data.title ]]</h2>
      <p v-if="data.subtitle" class="text-gray-600 text-sm">[[ data.subtitle ]]</p>
    </div>
    
    <!-- Products Grid -->
    <div :class="gridClasses">
      <div
        v-for="(product, index) in products"
        :key="index"
        class="product-item bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100"
      >
        <!-- Product Image -->
        <div class="product-image relative h-32 w-full bg-gray-100">
          <!-- Background Image -->
          <div 
            v-if="product.image" 
            class="absolute inset-0 bg-cover bg-center bg-no-repeat"
            :style="{ 
              backgroundImage: `url(${product.image})`
            }"
          ></div>
          
          <!-- Placeholder when no image -->
          <div 
            v-if="!product.image" 
            class="absolute inset-0 flex items-center justify-center"
          >
            <div class="text-center text-gray-400">
              <svg class="w-8 h-8 mx-auto mb-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              <p class="text-xs font-medium">Upload</p>
            </div>
          </div>
        </div>
        
        <!-- Product Info -->
        <div class="p-3">
          <h3 class="font-semibold text-gray-900 text-sm mb-1 leading-tight">
            [[ product.title || `Product ${index + 1}` ]]
          </h3>
          <p v-if="product.subtitle" class="text-gray-600 text-xs leading-relaxed">
            [[ product.subtitle ]]
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductGridComponent',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Products',
        subtitle: 'Browse our collection',
        gridSize: '2x2',
        products: [
          {
            title: 'Product 1',
            subtitle: 'Product description',
            image: null
          },
          {
            title: 'Product 2',
            subtitle: 'Product description',
            image: null
          },
          {
            title: 'Product 3',
            subtitle: 'Product description',
            image: null
          },
          {
            title: 'Product 4',
            subtitle: 'Product description',
            image: null
          }
        ]
      })
    }
  },
  computed: {
    products() {
      return this.data.products || []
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
.product-item {
  transition: all 0.3s ease;
}

.product-item:hover {
  transform: translateY(-2px);
}

.product-image [style*="background-image"] {
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: all 0.3s ease;
}

/* Responsive adjustments for different grid sizes */
.grid-cols-2 .product-item {
  min-height: 200px;
}

.grid-cols-3 .product-item {
  min-height: 180px;
}

.grid-cols-4 .product-item {
  min-height: 160px;
}
</style>
