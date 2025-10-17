<template>
  <div class="layout-builder h-screen bg-gray-50 flex">
    <!-- Left Sidebar - Component Library -->
    <div class="w-80 bg-white border-r border-gray-200 flex flex-col">
      <!-- Header -->
      <div class="p-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Layout Builder</h2>
        <p class="text-sm text-gray-500">Drag components to build your layout</p>
      </div>

      <!-- Global Controls -->
      <div class="p-4 border-b border-gray-200">
        <div class="space-y-3">
          <button 
            @click="saveLayout"
            :disabled="isSaving"
            class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            {{ isSaving ? 'Saving...' : 'Save Layout' }}
          </button>
          
          <div class="text-xs text-gray-500 text-center mt-2">
            Changes auto-save as you type
          </div>
          
          <button 
            @click="loadLayout"
            :disabled="isLoading"
            class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
          >
            {{ isLoading ? 'Loading...' : 'Load Layout' }}
          </button>

          <button 
            @click="showResetDialog = true"
            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors"
          >
            Reset Layout
          </button>
        </div>
      </div>

      <!-- Navbar Toggle -->
      <div class="p-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium text-gray-700">Show Navbar</span>
          <button
            @click="toggleNavbar"
            :class="[
              'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
              navbarVisible ? 'bg-blue-600' : 'bg-gray-200'
            ]"
          >
            <span
              :class="[
                'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                navbarVisible ? 'translate-x-6' : 'translate-x-1'
              ]"
            />
          </button>
        </div>
      </div>

      <!-- Component Library -->
      <div class="flex-1 overflow-y-auto p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-3">Components</h3>
        <div class="space-y-2">
          <ComponentItem
            v-for="component in availableComponents"
            :key="component.type"
            :component="component"
            @drag-start="handleDragStart"
          />
        </div>
      </div>

      <!-- Navbar Settings -->
      <div v-if="navbarVisible" class="border-t border-gray-200 p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-3">Navbar Settings</h3>
        <NavbarSettings
          :config="navbarConfig"
          @update="updateNavbarConfig"
        />
      </div>
    </div>

    <!-- Middle Section - Live Preview -->
    <div class="flex-1 flex items-center justify-center bg-gray-100">
      <div class="relative">
        <!-- iPhone 17 Pro Frame -->
        <div class="w-[430px] h-[932px] bg-black rounded-[60px] p-2 shadow-2xl">
          <div class="w-full h-full bg-white rounded-[52px] overflow-hidden relative">
            <!-- Status Bar -->
            <div class="h-12 bg-white flex items-center justify-between px-6 pt-2">
              <div class="flex items-center space-x-1">
                <div class="w-1 h-1 bg-black rounded-full"></div>
                <div class="w-1 h-1 bg-black rounded-full"></div>
                <div class="w-1 h-1 bg-black rounded-full"></div>
              </div>
              <div class="text-black text-sm font-semibold">9:41</div>
              <div class="flex items-center space-x-1">
                <div class="w-6 h-3 border border-black rounded-sm"></div>
                <div class="w-1 h-1 bg-black rounded-full"></div>
              </div>
            </div>

            <!-- Content Area -->
            <div class="h-[calc(100%-48px)] overflow-y-auto">
              <div
                v-if="layoutComponents.length === 0"
                class="h-full flex items-center justify-center text-gray-400"
              >
                <div class="text-center">
                  <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                  </div>
                  <p class="text-sm">Drag components here to start building</p>
                </div>
              </div>

              <div v-else class="space-y-0">
                <LayoutComponent
                  v-for="(component, index) in layoutComponents"
                  :key="component.id"
                  :component="component"
                  :index="index"
                  :is-selected="selectedComponent?.id === component.id"
                  @select="selectComponent"
                  @update="updateComponent"
                  @delete="deleteComponent"
                />
              </div>
            </div>

            <!-- Navbar -->
            <div
              v-if="navbarVisible"
              class="absolute bottom-0 left-0 right-0 h-20 bg-white border-t border-gray-200 flex items-center justify-around"
            >
              <NavbarButton
                v-for="button in navbarConfig.buttons"
                :key="button.id"
                :button="button"
                @update="updateNavbarButton"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Sidebar - Settings Panel -->
    <div class="w-80 bg-white border-l border-gray-200 flex flex-col">
      <div class="p-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Settings</h3>
        <p class="text-sm text-gray-500">
          {{ selectedComponent ? `Configure ${selectedComponent.type}` : 'Select a component to configure' }}
        </p>
      </div>

      <div class="flex-1 overflow-y-auto">
        <!-- Component Settings -->
        <div v-if="selectedComponent" class="p-4">
          <ComponentSettings
            :component="selectedComponent"
            @update="updateComponent"
          />
        </div>


        <!-- Default State -->
        <div v-else class="p-4">
          <div class="text-center text-gray-400">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            <p class="text-sm">Select a component to configure its settings</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Reset Confirmation Dialog -->
    <div
      v-if="showResetDialog"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
      <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Reset Layout</h3>
        <p class="text-gray-600 mb-6">
          Are you sure you want to reset your layout? This will clear all components and cannot be undone.
        </p>
        <div class="flex space-x-3">
          <button
            @click="showResetDialog = false"
            class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
          >
            Cancel
          </button>
          <button
            @click="resetLayout"
            class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
          >
            Reset
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import ComponentItem from './ComponentItem.vue'
import LayoutComponent from './LayoutComponent.vue'
import ComponentSettings from './ComponentSettings.vue'
import NavbarSettings from './NavbarSettings.vue'
import NavbarButton from './NavbarButton.vue'
import BannerComponent from './components/BannerComponent.vue'
import TripleBannerComponent from './components/TripleBannerComponent.vue'
import ProductGridComponent from './components/ProductGridComponent.vue'
import TripleRectangleComponent from './components/TripleRectangleComponent.vue'
import CategoryBlockComponent from './components/CategoryBlockComponent.vue'
import axios from 'axios'

export default {
  name: 'LayoutBuilder',
  components: {
    ComponentItem,
    LayoutComponent,
    ComponentSettings,
    NavbarSettings,
    NavbarButton,
    BannerComponent,
    TripleBannerComponent,
    ProductGridComponent,
    TripleRectangleComponent,
    CategoryBlockComponent
  },
  setup() {
    // Reactive state
    const layoutComponents = ref([])
    const selectedComponent = ref(null)
    const navbarVisible = ref(true)
    const showResetDialog = ref(false)
    const isSaving = ref(false)
    const isLoading = ref(false)

    // Navbar configuration
    const navbarConfig = reactive({
      buttons: [
        { id: 1, icon: 'home', text: 'Home', color: '#3B82F6', link: '/' },
        { id: 2, icon: 'heart', text: 'Favorites', color: '#EF4444', link: '/favorites' },
        { id: 3, icon: 'shopping-cart', text: 'Cart', color: '#10B981', link: '/cart' },
        { id: 4, icon: 'user', text: 'Profile', color: '#8B5CF6', link: '/profile' }
      ]
    })

    // Available components
    const availableComponents = [
      {
        type: 'banner',
        name: 'Banner',
        icon: 'image',
        description: 'Single image banner with title and subtitle',
        defaultData: {
          title: 'Banner Title',
          subtitle: 'Banner subtitle goes here',
          image: null,
          backgroundColor: '#3B82F6'
        }
      },
      {
        type: 'triple-banner',
        name: 'Triple Banner',
        icon: 'grid',
        description: 'Three image banners in a row',
        defaultData: {
          title: 'Triple Banner',
          subtitle: 'Three banner layout',
          banners: [
            {
              title: 'Banner 1',
              subtitle: 'First banner',
              image: null,
              backgroundColor: '#3B82F6'
            },
            {
              title: 'Banner 2',
              subtitle: 'Second banner',
              image: null,
              backgroundColor: '#10B981'
            },
            {
              title: 'Banner 3',
              subtitle: 'Third banner',
              image: null,
              backgroundColor: '#F59E0B'
            }
          ]
        }
      },
      {
        type: 'product-grid',
        name: 'Product Grid',
        icon: 'grid-3x3',
        description: 'Grid of products (2x2, 3x3, 4x4)',
        defaultData: {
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
        }
      },
      {
        type: 'category-block',
        name: 'Category Block',
        icon: 'tag',
        description: 'Category blocks (2x2, 3x3, 4x4)',
        defaultData: {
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
        }
      },
      {
        type: 'triple-rectangle',
        name: 'Triple Rectangle',
        icon: 'layout',
        description: 'Three rectangular blocks with content',
        defaultData: {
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
        }
      }
    ]

    // Methods
    const handleDragStart = (component) => {
      const newComponent = {
        id: Date.now(),
        type: component.type,
        data: { ...component.defaultData }
      }
      layoutComponents.value.push(newComponent)
    }

    const selectComponent = (component) => {
      selectedComponent.value = component
    }

    const updateComponent = async (componentId, newData) => {
      const index = layoutComponents.value.findIndex(c => c.id === componentId)
      if (index !== -1) {
        // Direct assignment for immediate updates
        layoutComponents.value[index].data = { ...layoutComponents.value[index].data, ...newData }
        
        // Force reactivity update by creating new array
        layoutComponents.value = [...layoutComponents.value]
        
        console.log('Component updated:', componentId, newData)
        
        // Auto-save changes to database
        await autoSaveLayout()
      }
    }

    // Clean component data by removing null/empty fields
    const cleanComponentData = (component) => {
      const cleaned = { ...component }
      
      // Remove null/empty image and link fields
      if (cleaned.data) {
        if (cleaned.data.image === null || cleaned.data.image === '') {
          delete cleaned.data.image
        }
        if (cleaned.data.link === null || cleaned.data.link === '') {
          delete cleaned.data.link
        }
        
        // Clean nested data for Triple Banner
        if (cleaned.data.banners && Array.isArray(cleaned.data.banners)) {
          cleaned.data.banners = cleaned.data.banners.map(banner => {
            const cleanBanner = { ...banner }
            if (cleanBanner.image === null || cleanBanner.image === '') {
              delete cleanBanner.image
            }
            if (cleanBanner.link === null || cleanBanner.link === '') {
              delete cleanBanner.link
            }
            return cleanBanner
          })
        }
        
        // Clean nested data for Product Grid
        if (cleaned.data.products && Array.isArray(cleaned.data.products)) {
          cleaned.data.products = cleaned.data.products.map(product => {
            const cleanProduct = { ...product }
            if (cleanProduct.image === null || cleanProduct.image === '') {
              delete cleanProduct.image
            }
            return cleanProduct
          })
        }
      }
      
      return cleaned
    }

    // Auto-save function
    const autoSaveLayout = async () => {
      try {
        // Clean all component data before saving
        const cleanedComponents = layoutComponents.value.map(cleanComponentData)
        
        const layoutName = 'Layout ' + new Date().toLocaleDateString()

        const response = await axios.post('/api/layout/save', {
          name: layoutName,
          layout_data: cleanedComponents,
          navbar_config: navbarConfig
        })
        
        if (response.data.ok) {
          console.log('Layout auto-saved successfully with cleaned data')
        } else {
          console.error('Auto-save failed:', response.data.error)
        }
      } catch (error) {
        console.error('Failed to auto-save layout:', error)
      }
    }

    const deleteComponent = (componentId) => {
      const index = layoutComponents.value.findIndex(c => c.id === componentId)
      if (index !== -1) {
        layoutComponents.value.splice(index, 1)
        if (selectedComponent.value?.id === componentId) {
          selectedComponent.value = null
        }
      }
    }

    const toggleNavbar = () => {
      navbarVisible.value = !navbarVisible.value
    }

    const updateNavbarConfig = (newConfig) => {
      Object.assign(navbarConfig, newConfig)
    }

    const updateNavbarButton = (buttonId, newData) => {
      const button = navbarConfig.buttons.find(b => b.id === buttonId)
      if (button) {
        Object.assign(button, newData)
      }
    }


    const saveLayout = async () => {
      isSaving.value = true
      try {
        // Clean all component data before saving
        const cleanedComponents = layoutComponents.value.map(cleanComponentData)
        
        // Prepare layout data in the exact format required
        const layoutName = 'Layout ' + new Date().toLocaleDateString()
        
        console.log('Saving layout data:', {
          name: layoutName,
          components_count: cleanedComponents.length,
          navbar_buttons_count: navbarConfig.buttons?.length || 0,
          layout_data: cleanedComponents,
          navbar_config: navbarConfig
        })
        
        const response = await axios.post('/api/layout/save', {
          name: layoutName,
          layout_data: cleanedComponents,
          navbar_config: navbarConfig
        })
        
        if (response.data.ok) {
          console.log('Layout saved successfully:', response.data)
          alert(`Layout saved successfully! Components: ${cleanedComponents.length}, Navbar buttons: ${navbarConfig.buttons?.length || 0}`)
        } else {
          throw new Error(response.data.error || 'Save failed')
        }
      } catch (error) {
        console.error('Failed to save layout:', error)
        alert('Failed to save layout: ' + error.message)
      } finally {
        isSaving.value = false
      }
    }

    const loadLayout = async () => {
      isLoading.value = true
      try {
        const response = await axios.get('/api/layout/')
        
        if (response.data.success) {
          const data = response.data.data
          
          // Load components data
          if (data.components && Array.isArray(data.components)) {
            layoutComponents.value = data.components
            console.log('Loaded components:', data.components)
          } else {
            layoutComponents.value = []
          }
          
          // Load navbar configuration
          if (data.navbar_config) {
            Object.assign(navbarConfig, data.navbar_config)
            navbarVisible.value = true
            console.log('Loaded navbar config:', data.navbar_config)
          } else {
            navbarVisible.value = false
          }
          
          console.log('Layout loaded successfully')
        } else {
          throw new Error(response.data.message || 'Load failed')
        }
      } catch (error) {
        console.error('Failed to load layout:', error)
        alert('Failed to load layout: ' + error.message)
      } finally {
        isLoading.value = false
      }
    }

    const resetLayout = async () => {
      try {
        const response = await axios.delete('/api/layout/reset')
        
        if (response.data.success) {
          layoutComponents.value = []
          selectedComponent.value = null
          showResetDialog.value = false
          console.log('Layout reset successfully')
        } else {
          throw new Error(response.data.message || 'Reset failed')
        }
      } catch (error) {
        console.error('Failed to reset layout:', error)
        alert('Failed to reset layout: ' + error.message)
      }
    }

    // Load layout on mount
    onMounted(() => {
      loadLayout()
    })

    return {
      layoutComponents,
      selectedComponent,
      navbarVisible,
      showResetDialog,
      isSaving,
      isLoading,
      navbarConfig,
      availableComponents,
      handleDragStart,
      selectComponent,
      updateComponent,
      deleteComponent,
      toggleNavbar,
      updateNavbarConfig,
      updateNavbarButton,
      saveLayout,
      loadLayout,
      resetLayout
    }
  }
}
</script>
