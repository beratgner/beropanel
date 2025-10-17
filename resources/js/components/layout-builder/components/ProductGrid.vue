<template>
  <div 
    class="product-grid-component cursor-pointer transition-all duration-200 hover:shadow-lg relative"
    :class="{ 'ring-2 ring-purple-500': isSelected }"
  >
    <!-- Title -->
    <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ data.title || 'Ürünler' }}</h3>
    
    <!-- Product Grid -->
    <!-- 1x1 Flash Sale Layout -->
    <div v-if="is1x1Grid()" class="w-full">
      <div class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow cursor-pointer" @click="handleProductClick(data.products[0])">
        <!-- Product Image -->
        <div class="bg-gray-100 overflow-hidden relative" style="min-height: 120px; max-height: 200px;">
          <img 
            v-if="data.products[0]?.image" 
            :src="data.products[0].image" 
            :alt="data.products[0].name"
            class="w-full h-auto object-contain"
            style="max-height: 200px;"
          />
          <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
            <div class="text-center">
              <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
              </svg>
              <p class="text-sm text-gray-400">Görsel yok</p>
            </div>
          </div>
          
          <!-- Discount Badge -->
          <div v-if="data.showDiscount && (data.products[0]?.originalPrice || data.originalPrice)" class="absolute top-2 right-2 text-white text-xs font-bold px-2 py-1 rounded-md" :style="{ backgroundColor: data.discountBgColor || '#EF4444' }">
            -{{ calculateDiscount(data.products[0]?.price || '99₺', data.products[0]?.originalPrice || data.originalPrice || '139₺') }}%
          </div>
          
          <!-- Countdown Timer - Overlay on bottom of image -->
          <div v-if="data.countdownDate" class="absolute bottom-2 left-2 right-2">
            <div 
              class="rounded-lg px-3 py-2 shadow-lg backdrop-blur-sm"
              :style="{ backgroundColor: data.countdownBgColor || 'rgba(0, 0, 0, 0.85)' }"
            >
              <div class="flex items-center justify-center space-x-2 text-white">
                <span class="text-xs font-medium">Kalan Süre:</span>
                <div class="flex items-center space-x-1">
                  <div class="w-1 h-1 bg-white rounded-full animate-pulse"></div>
                  <span class="text-xs font-bold">{{ countdown.days }}g {{ countdown.hours }}s {{ countdown.minutes }}d</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Flash Sale Content -->
        <div class="p-3 space-y-2">
          <!-- 1. Satır: Product Title -->
          <div class="text-center">
            <h4 class="font-semibold text-gray-900 text-base">{{ data.products[0]?.name || 'Ürün Adı' }}</h4>
          </div>
          
          <!-- 2. Satır: Flash Text ve Price -->
          <div class="flex items-center justify-between">
            <!-- Flash Text -->
            <div v-if="data.flashText" class="flex items-center space-x-1" :style="{ color: data.flashTextColor || '#DC2626' }">
              <span class="text-base">{{ data.flashTextEmoji || '🔥' }}</span>
              <span class="font-bold text-sm">{{ data.flashText }}</span>
            </div>
            <div v-else class="flex-1"></div>
            
            <!-- Price -->
            <div class="flex items-center space-x-2">
              <span class="text-purple-600 font-bold text-base">{{ data.products[0]?.price || '99₺' }}</span>
              <span v-if="data.originalPrice" class="text-gray-400 line-through text-sm">{{ data.originalPrice }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Regular Grid Layout -->
    <div v-else class="grid gap-4" :class="getGridClass()">
      <div 
        v-for="(product, index) in data.products"
        :key="index"
        class="bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md transition-shadow cursor-pointer"
        @click="handleProductClick(product)"
      >
        <!-- Product Image -->
        <div class="bg-gray-100 rounded-lg overflow-hidden mb-3 relative" style="width: 100px; height: 100px;">
          <img 
            v-if="product.image" 
            :src="product.image" 
            :alt="product.name"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
            <div class="text-center">
              <svg class="w-8 h-8 text-gray-400 mx-auto mb-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
              </svg>
              <p class="text-xs text-gray-400">Görsel yok</p>
            </div>
          </div>
          
          <!-- Discount Badge -->
          <div v-if="data.showDiscount && product.originalPrice" class="absolute top-2 right-2 text-white text-xs font-bold px-2 py-1 rounded-md" :style="{ backgroundColor: data.discountBgColor || '#EF4444' }">
            -{{ calculateDiscount(product.price, product.originalPrice) }}%
          </div>
        </div>
        
        <!-- Product Info -->
        <div class="text-center">
          <h4 class="font-medium text-gray-900 text-sm mb-1">{{ product.name }}</h4>
          <div class="flex items-center justify-center space-x-2">
            <p class="text-purple-600 font-semibold text-sm">{{ product.price }}</p>
            <p v-if="product.originalPrice" class="text-gray-400 text-xs line-through">{{ product.originalPrice }}</p>
          </div>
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
  name: 'ProductGrid',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        title: 'Ürünler',
        products: []
      })
    },
    componentId: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      countdown: {
        days: 0,
        hours: 0,
        minutes: 0,
        seconds: 0
      },
      countdownInterval: null
    }
  },
  computed: {
    isSelected() {
      // Check if this component is selected by parent
      const parent = this.$parent
      if (!parent || !parent.selectedComponent) return false
      return parent.selectedComponent.id === this.componentId
    },
    is1x1Grid() {
      return () => {
        const productCount = this.data.products?.length || 0
        return productCount === 1
      }
    }
  },
  mounted() {
    this.startCountdown()
  },
  beforeUnmount() {
    if (this.countdownInterval) {
      clearInterval(this.countdownInterval)
    }
  },
  methods: {
    
    getComponentType() {
      const productCount = this.data.products?.length || 0
      if (productCount === 1) return 'product-grid-1x1'
      if (productCount === 2) return 'product-grid-1x2'
      if (productCount === 4) return 'product-grid'
      if (productCount === 9) return 'product-grid-3x3'
      return 'product-grid'
    },
    
    getGridClass() {
      const productCount = this.data.products?.length || 0
      if (productCount <= 4) return 'grid-cols-2'
      if (productCount <= 9) return 'grid-cols-3'
      return 'grid-cols-4'
    },
    
    startCountdown() {
      if (!this.data.countdownDate) return
      
      const updateCountdown = () => {
        const now = new Date().getTime()
        const targetDate = new Date(this.data.countdownDate).getTime()
        const distance = targetDate - now
        
        if (distance > 0) {
          this.countdown.days = Math.floor(distance / (1000 * 60 * 60 * 24))
          this.countdown.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
          this.countdown.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))
          this.countdown.seconds = Math.floor((distance % (1000 * 60)) / 1000)
        } else {
          this.countdown.days = 0
          this.countdown.hours = 0
          this.countdown.minutes = 0
          this.countdown.seconds = 0
          if (this.countdownInterval) {
            clearInterval(this.countdownInterval)
          }
        }
      }
      
      updateCountdown()
      this.countdownInterval = setInterval(updateCountdown, 1000)
    },
    
    calculateDiscount(currentPrice, originalPrice) {
      const current = parseFloat(currentPrice.replace(/[^\d]/g, ''))
      const original = parseFloat(originalPrice.replace(/[^\d]/g, ''))
      if (original > current) {
        return Math.round(((original - current) / original) * 100)
      }
      return 0
    },
    
    handleProductClick(product) {
      if (product.link && product.link.trim()) {
        window.open(product.link, '_blank')
      } else {
        // Ürün ayarlarını aç
        this.$emit('open-product-settings', {
          componentId: this.componentId,
          productIndex: this.data.products.findIndex(p => p === product),
          product: product
        })
      }
    }
  }
}
</script>

<style scoped>
.product-grid-component {
  transition: all 0.2s ease;
}

.product-grid-component:hover {
  transform: translateY(-2px);
}
</style>
