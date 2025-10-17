<template>
  <div
    class="layout-component relative group"
    :class="{ 'ring-2 ring-blue-500': isSelected }"
    @click="$emit('select', component)"
  >
    <!-- Component Content -->
    <BannerComponent v-if="component.type === 'banner'" :data="component.data" />
    <TripleBannerComponent v-else-if="component.type === 'triple-banner'" :data="component.data" />
    <ProductGridComponent v-else-if="component.type === 'product-grid'" :data="component.data" />
    <CategoryBlockComponent v-else-if="component.type === 'category-block'" :data="component.data" />
    <TripleRectangleComponent v-else-if="component.type === 'triple-rectangle'" :data="component.data" />

    <!-- Component Controls -->
    <div
      v-if="isSelected"
      class="absolute -top-2 -right-2 z-10 flex space-x-1"
    >
      <button
        @click.stop="$emit('delete', component.id)"
        class="w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors"
        title="Delete component"
      >
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Hover Overlay -->
    <div
      v-if="!isSelected"
      class="absolute inset-0 bg-blue-500 bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-200 pointer-events-none"
    ></div>
  </div>
</template>

<script>
import BannerComponent from './components/BannerComponent.vue'
import TripleBannerComponent from './components/TripleBannerComponent.vue'
import ProductGridComponent from './components/ProductGridComponent.vue'
import CategoryBlockComponent from './components/CategoryBlockComponent.vue'
import TripleRectangleComponent from './components/TripleRectangleComponent.vue'

export default {
  name: 'LayoutComponent',
  components: {
    BannerComponent,
    TripleBannerComponent,
    ProductGridComponent,
    CategoryBlockComponent,
    TripleRectangleComponent
  },
  props: {
    component: {
      type: Object,
      required: true
    },
    index: {
      type: Number,
      required: true
    },
    isSelected: {
      type: Boolean,
      default: false
    }
  },
  emits: ['select', 'update', 'delete']
}
</script>

<style scoped>
.layout-component {
  transition: all 0.2s ease;
}

.layout-component:hover {
  transform: translateY(-1px);
}
</style>
