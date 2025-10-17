<template>
  <div class="layout-builder h-screen bg-gray-50 flex">
    <!-- Sol Panel - Component Listesi -->
    <div class="w-80 bg-gradient-to-b from-purple-100 to-purple-50 border-r border-purple-200 flex flex-col">
      <!-- Header -->
      <div class="p-6 border-b border-purple-200">
        <div class="bg-purple-600 text-white px-4 py-2 rounded-lg text-center font-semibold">
          Layout Builder
        </div>
      </div>

      <!-- Navbar Section -->
      <div class="p-4 border-b border-purple-200">
        <h3 class="text-sm font-semibold text-purple-700 mb-3 px-2">Navbar</h3>
        <div class="space-y-2">
          <button 
            @click="selectNavbarForSettings"
            class="w-full flex items-center p-3 bg-white hover:bg-purple-50 rounded-lg cursor-pointer transition-colors border border-purple-200"
          >
            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
              </svg>
            </div>
            <div class="flex-1 text-left">
              <h4 class="text-sm font-medium text-gray-800">Navbar Ayarları</h4>
              <p class="text-xs text-gray-500">Alt navigasyon çubuğu</p>
            </div>
          </button>
        </div>
      </div>
      
      <!-- Component List -->
      <div class="flex-1 p-4 overflow-y-auto">
        <div class="space-y-4">
          <!-- Banner Components -->
          <div>
            <h4 class="text-sm font-semibold text-purple-700 mb-2 px-2">Banner Bileşenleri</h4>
            <div class="space-y-2">
              <button 
                v-for="component in bannerComponents"
                :key="component.type"
                @click="addComponent(component.type)"
                class="w-full p-3 bg-white border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 text-left"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-medium text-gray-900">{{ component.name }}</h3>
                    <p class="text-sm text-gray-500">{{ component.description }}</p>
                  </div>
                </div>
              </button>
            </div>
          </div>
          
          <!-- Product Components -->
          <div>
            <h4 class="text-sm font-semibold text-purple-700 mb-2 px-2">Ürün Bileşenleri</h4>
            <div class="space-y-2">
              <button 
                v-for="component in productComponents"
                :key="component.type"
                @click="addComponent(component.type)"
                class="w-full p-3 bg-white border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 text-left"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-medium text-gray-900">{{ component.name }}</h3>
                    <p class="text-sm text-gray-500">{{ component.description }}</p>
                  </div>
                </div>
              </button>
            </div>
          </div>
          
          <!-- Category Components -->
          <div>
            <h4 class="text-sm font-semibold text-purple-700 mb-2 px-2">Kategori Bileşenleri</h4>
            <div class="space-y-2">
              <button 
                v-for="component in categoryComponents"
                :key="component.type"
                @click="addComponent(component.type)"
                class="w-full p-3 bg-white border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 text-left"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-medium text-gray-900">{{ component.name }}</h3>
                    <p class="text-sm text-gray-500">{{ component.description }}</p>
                  </div>
                </div>
              </button>
            </div>
          </div>
          
          <!-- Other Components -->
          <div>
            <h4 class="text-sm font-semibold text-purple-700 mb-2 px-2">Diğer Bileşenler</h4>
            <div class="space-y-2">
              <button 
                v-for="component in otherComponents"
                :key="component.type"
                @click="addComponent(component.type)"
                class="w-full p-3 bg-white border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition-all duration-200 text-left"
              >
                <div class="flex items-center space-x-3">
                  <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="font-medium text-gray-900">{{ component.name }}</h3>
                    <p class="text-sm text-gray-500">{{ component.description }}</p>
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Add Component Button -->
      <div class="p-4 border-t border-purple-200">
        <button 
          @click="addSelectedComponent"
          class="w-full bg-purple-600 text-white py-3 px-4 rounded-lg hover:bg-purple-700 transition-colors flex items-center justify-center space-x-2"
        >
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"/>
          </svg>
          <span>Bileşen Ekle</span>
        </button>
      </div>
    </div>

    <!-- Orta Panel - iPhone 17 Pro Live Preview -->
    <div class="flex-1 flex items-center justify-center bg-gray-100 p-8">
      <div class="relative">
        <!-- iPhone 17 Pro Frame -->
        <div class="w-[361px] h-[782px] bg-black rounded-[50px] p-1.5 shadow-2xl">
          <!-- Screen -->
          <div class="w-full h-full bg-white rounded-[43px] overflow-hidden relative">
            <!-- Status Bar -->
            <div class="h-10 bg-white flex items-center justify-between px-5 pt-1">
              <div class="flex items-center space-x-1">
                <!-- Signal bars -->
                <div class="flex items-end space-x-0.5">
                  <div class="w-1 h-1.5 bg-black rounded-sm"></div>
                  <div class="w-1 h-2 bg-black rounded-sm"></div>
                  <div class="w-1 h-2.5 bg-black rounded-sm"></div>
                  <div class="w-1 h-3 bg-black rounded-sm"></div>
                </div>
                <!-- WiFi icon -->
                <svg class="w-3 h-3 text-black" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M17.778 8.222c-4.296-4.296-11.26-4.296-15.556 0A1 1 0 01.808 6.808c5.076-5.076 13.308-5.076 18.384 0a1 1 0 01-1.414 1.414zM14.95 11.05c-2.343-2.343-6.142-2.343-8.485 0a1 1 0 01-1.414-1.414c3.118-3.118 8.195-3.118 11.313 0a1 1 0 01-1.414 1.414zM12.12 13.88a3.5 3.5 0 00-4.95 0 1 1 0 01-1.414-1.414 5.5 5.5 0 017.778 0 1 1 0 01-1.414 1.414z" clip-rule="evenodd"/>
                </svg>
              </div>
              <span class="text-black font-semibold text-sm">10:18</span>
              <div class="flex items-center space-x-1">
                <!-- Battery -->
                <div class="flex items-center space-x-1">
                  <span class="text-black text-xs font-medium">100%</span>
                  <div class="relative">
                    <div class="w-6 h-3 border border-black rounded-sm">
                      <div class="w-full h-full bg-green-500 rounded-sm"></div>
                    </div>
                    <div class="absolute -right-0.5 top-0.5 w-0.5 h-2 bg-black rounded-r-sm"></div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Live Preview Content -->
            <div class="flex-1 overflow-y-auto" style="height: calc(100% - 90px);">
              <div v-if="components.length === 0" class="h-full flex items-center justify-center text-gray-400">
                <div class="text-center">
                  <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"/>
                    </svg>
                  </div>
                  <p class="text-lg font-medium">Bileşen ekleyin</p>
                  <p class="text-sm">layout oluşturmaya başlayın</p>
                </div>
              </div>
              
              <div v-else class="space-y-4 p-4">
                <div 
                  v-for="(component, index) in components"
                  :key="component.id"
                  class="relative group"
                >
                  <!-- Component Controls - Üst tarafta -->
                  <div 
                    class="absolute top-2 right-2 flex space-x-1 opacity-100 transition-opacity duration-200"
                  >
                    <!-- Move Up/Down -->
                    <button 
                      v-if="index > 0"
                      @click.stop.prevent="moveComponentUp(index)"
                      @mousedown.stop
                      @mouseup.stop
                      class="w-7 h-7 bg-gray-700 text-white rounded-md flex items-center justify-center hover:bg-gray-600 transition-colors text-xs z-10"
                      title="Yukarı Taşı"
                    >
                      ↑
                    </button>
                    <button 
                      v-if="index < components.length - 1"
                      @click.stop.prevent="moveComponentDown(index)"
                      @mousedown.stop
                      @mouseup.stop
                      class="w-7 h-7 bg-gray-700 text-white rounded-md flex items-center justify-center hover:bg-gray-600 transition-colors text-xs z-10"
                      title="Aşağı Taşı"
                    >
                      ↓
                    </button>
                    
                    <!-- Delete -->
                    <button 
                      @click.stop.prevent="deleteComponent(component.id)"
                      @mousedown.stop
                      @mouseup.stop
                      class="w-7 h-7 bg-red-500 text-white rounded-md flex items-center justify-center hover:bg-red-600 transition-colors text-xs z-10"
                      title="Sil"
                    >
                      ×
                    </button>
                  </div>
                  
                  <component
                    :is="getComponentName(component.type)"
                    :data="component.data"
                    :component-id="component.id"
                    @click="selectComponent(component)"
                    @update-component="(id, data) => updateComponent(id, data)"
                    @open-product-settings="handleProductSettings"
                  />
                </div>
              </div>
            </div>
            
            <!-- Bottom Navbar -->
            <div v-if="showNavbar" class="absolute bottom-0 left-0 right-0 bg-gray-800 h-16 flex items-center justify-around">
              <div 
                v-for="button in navbarConfig.buttons"
                :key="button.id"
                class="flex flex-col items-center space-y-1"
              >
                <div class="w-6 h-6 rounded-full flex items-center justify-center" :style="{ backgroundColor: button.color }">
                  <!-- Home Icon -->
                  <svg v-if="button.icon === 'home'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                  </svg>
                  <!-- Heart Icon -->
                  <svg v-else-if="button.icon === 'heart'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                  </svg>
                  <!-- Shopping Cart Icon -->
                  <svg v-else-if="button.icon === 'shopping-cart'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                  </svg>
                  <!-- User Icon -->
                  <svg v-else-if="button.icon === 'user'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                  </svg>
                  <!-- Search Icon -->
                  <svg v-else-if="button.icon === 'search'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                  </svg>
                  <!-- Star Icon -->
                  <svg v-else-if="button.icon === 'star'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                  <!-- Bell Icon -->
                  <svg v-else-if="button.icon === 'bell'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                  </svg>
                  <!-- Settings Icon -->
                  <svg v-else-if="button.icon === 'settings'" class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                  </svg>
                  <!-- Default Circle if no icon -->
                  <div v-else class="w-2 h-2 bg-white rounded-full"></div>
                </div>
                <span class="text-xs text-gray-300">{{ button.text }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sağ Panel - Component Settings -->
    <div class="w-80 bg-white border-l border-gray-200 flex flex-col">
      <!-- Header -->
      <div v-if="selectedComponent" class="p-4 border-b border-gray-200">
        <div class="flex items-center justify-between mb-3">
          <h3 class="text-lg font-semibold text-gray-800">
            Düzenle / {{ getComponentDisplayName(selectedComponent?.type) }}
          </h3>
        </div>
      </div>
      
      <!-- Settings Content -->
      <div class="flex-1 overflow-y-auto">
        <ComponentSettings 
          v-if="selectedComponent"
          :key="selectedComponent.id"
          :component="selectedComponent"
          @update-component="updateComponent"
        />
        
        <div v-else class="text-center text-gray-400 py-8">
          <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <p>Bir bileşen seçin</p>
          <p class="text-sm">ayarlarını düzenlemek için</p>
        </div>
      </div>
      
      
      <!-- Save and Reset Buttons -->
      <div class="p-4 border-t border-gray-200 space-y-3">
        <button 
          @click="saveLayout"
          :disabled="isSaving"
          class="w-full bg-purple-600 text-white py-3 px-4 rounded-lg hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          {{ isSaving ? 'Kaydediliyor...' : 'Layout Kaydet' }}
        </button>
        
        <button 
          @click="resetLayout"
          class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors"
        >
          Layout'u Sıfırla
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import Banner from './components/Banner.vue'
import ImageBanner from './components/ImageBanner.vue'
import TripleBanner from './components/TripleBanner.vue'
import TripleImageBanner from './components/TripleImageBanner.vue'
import ScrollingText from './components/ScrollingText.vue'
import ProductGrid from './components/ProductGrid.vue'
import CategoryBlock from './components/CategoryBlock.vue'
import Divider from './components/Divider.vue'
import ComponentSettings from '../ComponentSettings.vue'

export default {
  name: 'LayoutBuilder',
  components: {
    Banner,
    ImageBanner,
    TripleBanner,
    TripleImageBanner,
    ScrollingText,
    ProductGrid,
    CategoryBlock,
    Divider,
    ComponentSettings
  },
  data() {
    return {
      components: [],
      selectedComponent: null,
      isSaving: false,
      showNavbar: true,
              navbarConfig: {
                buttons: [
                  { id: 1, icon: 'home', text: 'Home', color: '#3B82F6', link: '/' },
                  { id: 2, icon: 'heart', text: 'Favorites', color: '#EF4444', link: '/favorites' },
                  { id: 3, icon: 'shopping-cart', text: 'Cart', color: '#10B981', link: '/cart' },
                  { id: 4, icon: 'user', text: 'Profile', color: '#8B5CF6', link: '/profile' }
                ]
              },
              availableIcons: [
                { name: 'home', label: 'Ana Sayfa' },
                { name: 'heart', label: 'Favoriler' },
                { name: 'shopping-cart', label: 'Sepet' },
                { name: 'user', label: 'Profil' },
                { name: 'search', label: 'Arama' },
                { name: 'star', label: 'Yıldız' },
                { name: 'bell', label: 'Bildirim' },
                { name: 'settings', label: 'Ayarlar' }
              ],
      availableComponents: [
        {
          type: 'banner',
          name: 'Yazı Banneri (2.7:1)',
          description: 'Sadece yazı banner',
          icon: 'BannerIcon'
        },
        {
          type: 'image-banner',
          name: 'Görsel Banneri (2.7:1)',
          description: 'Sadece görsel banner',
          icon: 'ImageBannerIcon'
        },
        {
          type: 'triple-banner',
          name: 'Üçlü Yazı Banner',
          description: 'Üç yazılı banner',
          icon: 'TripleBannerIcon'
        },
        {
          type: 'triple-image-banner',
          name: 'Üçlü Görsel Banner',
          description: 'Üç görsel banner',
          icon: 'TripleImageBannerIcon'
        },
        {
          type: 'scrolling-text',
          name: 'Kayan Yazı / Flash Banner',
          description: 'Soldan sağa kayan yazı',
          icon: 'ScrollingTextIcon'
        },
        {
          type: 'product-grid-1x1',
          name: 'Flash Ürün Grid',
          description: 'Flash sale ürün gridi',
          icon: 'ProductGridIcon'
        },
        {
          type: 'product-grid-1x2',
          name: 'Ürün Grid (1x2)',
          description: '1x2 ürün grid',
          icon: 'ProductGridIcon'
        },
        {
          type: 'product-grid',
          name: 'Ürün Grid (2x2)',
          description: '2x2 ürün grid',
          icon: 'ProductGridIcon'
        },
        {
          type: 'category-block-1x2',
          name: 'Kategori Blok (1x2)',
          description: '1x2 kategori blok',
          icon: 'CategoryBlockIcon'
        },
        {
          type: 'category-block',
          name: 'Kategori Blok (2x2)',
          description: '2x2 kategori blok',
          icon: 'CategoryBlockIcon'
        },
        {
          type: 'divider',
          name: 'Bölücü',
          description: 'Sayfa bölücü',
          icon: 'DividerIcon'
        }
      ]
    }
  },
  computed: {
    bannerComponents() {
      return this.availableComponents.filter(c => ['banner', 'image-banner', 'triple-banner', 'triple-image-banner', 'scrolling-text'].includes(c.type))
    },
    productComponents() {
      return this.availableComponents.filter(c => c.type.startsWith('product-grid'))
    },
    categoryComponents() {
      return this.availableComponents.filter(c => c.type.startsWith('category-block'))
    },
    otherComponents() {
      return this.availableComponents.filter(c => ['divider'].includes(c.type))
    }
  },
  mounted() {
    console.log('🚀 LayoutBuilder mounted')
    this.loadLayout()
  },
  methods: {
    addComponent(type) {
      const componentId = `component_${Date.now()}`
      
      let componentData = {}
      
      if (type === 'banner') {
        componentData = {
          title: 'YENİ SEZON',
          subtitle: 'Koleksiyonu keşfedin',
          image: null,
          textColor: '#000000',
          titleSize: 24,
          subtitleSize: 16,
          textAlign: 'center',
          fontStyle: 'normal',
          fontWeight: 600,
          link: ''
        }
      } else if (type === 'image-banner') {
        componentData = {
          image: null,
          link: ''
        }
            } else if (type === 'triple-banner') {
              componentData = {
                banners: [
                  { title: 'Banner 1', subtitle: 'Alt başlık 1', backgroundColor: '#3B82F6', link: '' },
                  { title: 'Banner 2', subtitle: 'Alt başlık 2', backgroundColor: '#10B981', link: '' },
                  { title: 'Banner 3', subtitle: 'Alt başlık 3', backgroundColor: '#EF4444', link: '' }
                ]
              }
            } else if (type === 'triple-image-banner') {
              componentData = {
                banners: [
                  { image: null, link: '' },
                  { image: null, link: '' },
                  { image: null, link: '' }
                ]
              }
      } else if (type === 'product-grid-1x1') {
        componentData = {
          title: 'Flash İndirim',
          products: [
            { name: 'Ürün 1', price: '99₺', originalPrice: '139₺', image: null, link: '' }
          ],
          discount: 28,
          flashText: 'Flash İndirim',
          flashTextEmoji: '🔥',
          flashTextColor: '#DC2626',
          originalPrice: '139₺',
          countdownDate: new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).toISOString(), // 3 gün sonra
          countdownBgColor: 'rgba(0, 0, 0, 0.85)',
          showDiscount: true,
          discountBgColor: '#EF4444'
        }
      } else if (type === 'product-grid-1x2') {
        componentData = {
          title: 'Ürünler',
          products: [
            { name: 'Ürün 1', price: '99₺', originalPrice: '139₺', image: null, link: '' },
            { name: 'Ürün 2', price: '149₺', originalPrice: '199₺', image: null, link: '' }
          ],
          showDiscount: true,
          discountBgColor: '#EF4444'
        }
      } else if (type === 'product-grid') {
        componentData = {
          title: 'Ürünler',
          products: [
            { name: 'Ürün 1', price: '99₺', originalPrice: '139₺', image: null, link: '' },
            { name: 'Ürün 2', price: '149₺', originalPrice: '199₺', image: null, link: '' },
            { name: 'Ürün 3', price: '199₺', originalPrice: '279₺', image: null, link: '' },
            { name: 'Ürün 4', price: '249₺', originalPrice: '349₺', image: null, link: '' }
          ],
          showDiscount: true,
          discountBgColor: '#EF4444'
        }
      } else if (type === 'category-block-1x2') {
        componentData = {
          title: 'Kategoriler',
          categories: [
            { name: 'Kategori 1', image: null, link: '' },
            { name: 'Kategori 2', image: null, link: '' }
          ]
        }
      } else if (type === 'category-block') {
        componentData = {
          title: 'Kategoriler',
          categories: [
            { name: 'Kategori 1', image: null, link: '' },
            { name: 'Kategori 2', image: null, link: '' },
            { name: 'Kategori 3', image: null, link: '' },
            { name: 'Kategori 4', image: null, link: '' }
          ]
        }
      } else if (type === 'scrolling-text') {
        componentData = {
          text: '🎉 Özel Fırsatlar! Hemen Keşfedin! 🎉',
          backgroundColor: '#3B82F6',
          link: '',
          speed: 10
        }
      } else if (type === 'navbar') {
        componentData = {
          showNavbar: this.showNavbar,
          buttons: this.navbarConfig.buttons
        }
      } else if (type === 'divider') {
        componentData = {
          height: 20,
          color: '#E5E7EB'
        }
      }
      
      const newComponent = {
        id: componentId,
        type: type,
        data: componentData
      }

      this.components.push(newComponent)
      this.selectedComponent = newComponent
      
      console.log('✅ Component added:', newComponent)
    },
    
    addSelectedComponent() {
      // Add the first available component type
      this.addComponent('banner')
    },
    
    selectComponent(component) {
      console.log('🔄 Selecting component:', component.type, component.id)
      
      // Clear previous selection completely
      this.selectedComponent = null
      
      // Force update to clear previous selection
      this.$forceUpdate()
      
      // Wait for DOM update
      this.$nextTick(() => {
        // Set new selection with fresh data
        this.selectedComponent = {
          ...component,
          data: { ...component.data }
        }
        
        console.log('✅ Component selected:', this.selectedComponent.type, this.selectedComponent.id)
        console.log('🔄 Component data:', this.selectedComponent.data)
        
        // Force update again to show new selection
        this.$forceUpdate()
      })
    },
    
    handleProductSettings(data) {
      console.log('🔄 Opening product settings:', data)
      
      // Component'i bul
      const component = this.components.find(c => c.id === data.componentId)
      if (!component) return
      
      // Seçili ürün bilgisini component data'sına ekle
      const updatedComponent = {
        ...component,
        data: {
          ...component.data,
          selectedProductIndex: data.productIndex,
          selectedProduct: data.product
        }
      }
      
      // Component'i seç
      this.selectedComponent = updatedComponent
      console.log('✅ Product settings opened for product:', data.productIndex)
    },
    
    selectNavbarForSettings() {
      this.selectedComponent = {
        id: 'navbar-settings',
        type: 'navbar',
        data: {
          showNavbar: this.showNavbar,
          buttons: this.navbarConfig.buttons
        }
      }
      console.log('✅ Navbar settings selected')
    },
    
    updateComponent(componentId, newData) {
      // Handle navbar settings update
      if (componentId === 'navbar-settings') {
        this.showNavbar = newData.showNavbar
        this.navbarConfig.buttons = newData.buttons
        console.log('✅ Navbar settings updated:', newData)
        return
      }
      
      const componentIndex = this.components.findIndex(c => c.id === componentId)
      if (componentIndex !== -1) {
        this.components[componentIndex].data = newData
        
        if (this.selectedComponent && this.selectedComponent.id === componentId) {
          this.selectedComponent.data = newData
        }
        
        console.log('✅ Component updated:', newData)
        
        // Auto-save disabled - only manual save
      }
    },
    
    moveComponentUp(index) {
      console.log('🔄 moveComponentUp called with index:', index)
      console.log('🔄 Components before:', this.components.length)
      if (index > 0) {
        const component = this.components.splice(index, 1)[0]
        this.components.splice(index - 1, 0, component)
        console.log('✅ Component moved up')
        console.log('🔄 Components after:', this.components.length)
        this.$forceUpdate()
      } else {
        console.log('❌ Cannot move up - already at top')
      }
    },
    
    moveComponentDown(index) {
      console.log('🔄 moveComponentDown called with index:', index)
      console.log('🔄 Components before:', this.components.length)
      if (index < this.components.length - 1) {
        const component = this.components.splice(index, 1)[0]
        this.components.splice(index + 1, 0, component)
        console.log('✅ Component moved down')
        console.log('🔄 Components after:', this.components.length)
        this.$forceUpdate()
      } else {
        console.log('❌ Cannot move down - already at bottom')
      }
    },
    
    deleteComponent(componentId) {
      console.log('🔄 deleteComponent called with id:', componentId)
      console.log('🔄 Components before:', this.components.length)
      if (confirm('Bu bileşeni silmek istediğinizden emin misiniz?')) {
        const componentIndex = this.components.findIndex(c => c.id === componentId)
        console.log('🔄 Component index found:', componentIndex)
        if (componentIndex !== -1) {
          this.components.splice(componentIndex, 1)
          
          // Clear selection if deleted component was selected
          if (this.selectedComponent && this.selectedComponent.id === componentId) {
            this.selectedComponent = null
          }
          
          console.log('✅ Component deleted')
          console.log('🔄 Components after:', this.components.length)
          this.$forceUpdate()
        } else {
          console.log('❌ Component not found')
        }
      } else {
        console.log('❌ Delete cancelled by user')
      }
    },
    
    getComponentName(type) {
      const componentMap = {
        'banner': 'Banner',
        'image-banner': 'ImageBanner',
        'triple-banner': 'TripleBanner',
        'triple-image-banner': 'TripleImageBanner',
        'scrolling-text': 'ScrollingText',
        'product-grid-1x1': 'ProductGrid',
        'product-grid-1x2': 'ProductGrid',
        'product-grid': 'ProductGrid',
        'category-block-1x2': 'CategoryBlock',
        'category-block': 'CategoryBlock',
        'divider': 'Divider'
      }
      return componentMap[type] || 'Banner'
    },
    
    getComponentDisplayName(type) {
      const nameMap = {
        'banner': 'Yazı Banneri',
        'image-banner': 'Görsel Banneri',
        'triple-banner': 'Üçlü Banner',
        'divider': 'Bölücü'
      }
      return nameMap[type] || 'Bileşen'
    },
    
    async saveLayout() {
      // Confirmation popup
      const confirmed = confirm('Yaptığınız değişiklikler uygulamanıza aktarılacak işlemi onaylıyor musunuz?')
      if (!confirmed) {
        console.log('❌ Save cancelled by user')
        return
      }

      this.isSaving = true
      console.log('💾 Saving layout...')
      console.log('💾 Components:', this.components)
      console.log('💾 Navbar config:', this.navbarConfig)
      
      try {
        const layoutData = {
          name: `Layout ${new Date().toLocaleDateString('tr-TR')}`,
          layout_data: this.components,
          navbar_config: {
            ...this.navbarConfig,
            showNavbar: this.showNavbar
          },
          updated_at: new Date().toISOString()
        }

        console.log('💾 Sending data:', layoutData)
        const response = await axios.post('/layout/save', layoutData)
        console.log('💾 Response:', response.data)
        
        if (response.data.ok) {
          console.log('✅ Layout saved successfully')
          alert('Layout başarıyla kaydedildi!')
        } else {
          throw new Error(response.data.error || 'Save failed')
        }
      } catch (error) {
        console.error('❌ Save failed:', error)
        console.error('❌ Error details:', {
          message: error.message,
          response: error.response?.data,
          status: error.response?.status
        })
        alert('Layout kaydedilemedi: ' + error.message)
      } finally {
        this.isSaving = false
      }
    },
    
    async loadLayout() {
      console.log('🔄 Loading layout...')
      
      try {
        const response = await axios.get('/layout')
        const data = response.data
        
        if (data && Array.isArray(data.components)) {
          this.components = data.components
          this.navbarConfig = data.navbar_config || this.navbarConfig
          this.showNavbar = data.navbar_config?.showNavbar !== undefined ? data.navbar_config.showNavbar : true
          console.log('✅ Layout loaded:', data)
        } else {
          console.log('⚠️ No layout data found')
        }
      } catch (error) {
        console.error('❌ Load failed:', error)
      }
    },
    
    async autoSaveLayout() {
      try {
        console.log('💾 Auto-saving layout...')
        const layoutData = {
          name: `Layout ${new Date().toLocaleDateString('tr-TR')}`,
          layout_data: this.components,
          navbar_config: {
            ...this.navbarConfig,
            showNavbar: this.showNavbar
          },
          updated_at: new Date().toISOString()
        }

        const response = await axios.post('/layout/save', layoutData)
        
        if (response.data.ok) {
          console.log('✅ Layout auto-saved successfully')
        } else {
          console.error('❌ Auto-save failed:', response.data.error)
        }
      } catch (error) {
        console.error('❌ Failed to auto-save layout:', error)
      }
    },
    
    async resetLayout() {
      if (confirm('Tüm layout verilerini silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.')) {
        try {
          console.log('🔄 Resetting layout...')
          const response = await axios.delete('/layout/reset')
          
          if (response.data.ok) {
            console.log('✅ Layout reset successfully')
            // Clear local state
            this.components = []
            this.selectedComponent = null
            this.showNavbar = true
            this.navbarConfig = {
              buttons: [
                { id: 1, icon: 'home', text: 'Home', color: '#3B82F6', link: '/' },
                { id: 2, icon: 'heart', text: 'Favorites', color: '#EF4444', link: '/favorites' },
                { id: 3, icon: 'shopping-cart', text: 'Cart', color: '#10B981', link: '/cart' },
                { id: 4, icon: 'user', text: 'Profile', color: '#8B5CF6', link: '/profile' }
              ]
            }
            alert('Layout başarıyla sıfırlandı!')
          }
        } catch (error) {
          console.error('❌ Reset failed:', error)
          alert('Layout sıfırlanırken hata oluştu: ' + error.message)
        }
      }
    }
  }
}
</script>

<style scoped>
.layout-builder {
  font-family: 'Inter', sans-serif;
}
</style>