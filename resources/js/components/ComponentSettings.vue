ka<template>
  <div class="component-settings p-4">
    <div v-if="component.type === 'banner'" class="space-y-6">
      <!-- Başlık -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz."
        />
      </div>
      
      <!-- Başlık Yazı Boyutu -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık Yazı Boyutu</label>
        <div class="space-y-2">
          <input 
            v-model="localData.titleSize"
            type="range"
            min="12"
            max="48"
            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
          />
          <div class="flex justify-between text-sm text-gray-500">
            <span>12 px</span>
            <span class="font-medium text-purple-600">{{ localData.titleSize || 24 }} px</span>
            <span>48 px</span>
          </div>
        </div>
      </div>
      
      <!-- Başlık Yazı Rengi -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık Yazı Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.textColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.textColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#1c1c1c"
          />
        </div>
      </div>
      
      <!-- Başlık Yazı Hizalama -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık Yazı Hizalama</label>
        <div class="flex space-x-2">
          <button 
            @click="localData.textAlign = 'left'"
            :class="[
              'p-2 border rounded-lg transition-colors',
              localData.textAlign === 'left' ? 'bg-purple-100 border-purple-500 text-purple-700' : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50'
            ]"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
            </svg>
          </button>
          <button 
            @click="localData.textAlign = 'center'"
            :class="[
              'p-2 border rounded-lg transition-colors',
              localData.textAlign === 'center' ? 'bg-purple-100 border-purple-500 text-purple-700' : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50'
            ]"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
            </svg>
          </button>
          <button 
            @click="localData.textAlign = 'right'"
            :class="[
              'p-2 border rounded-lg transition-colors',
              localData.textAlign === 'right' ? 'bg-purple-100 border-purple-500 text-purple-700' : 'bg-white border-gray-300 text-gray-600 hover:bg-gray-50'
            ]"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
            </svg>
          </button>
        </div>
      </div>
      
      <!-- Başlık Yazı Stili -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık Yazı Stili</label>
        <select 
          v-model="localData.fontStyle"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
        >
          <option value="normal">normal</option>
          <option value="italic">italic</option>
        </select>
      </div>
      
      <!-- Başlık Yazı Kalınlığı -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık Yazı Kalınlığı</label>
        <select 
          v-model="localData.fontWeight"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
        >
          <option value="400">400</option>
          <option value="500">500</option>
          <option value="600">600</option>
          <option value="700">700</option>
          <option value="800">800</option>
          <option value="900">900</option>
        </select>
      </div>
      
      <!-- Alt Başlık -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Alt Başlık</label>
        <input 
          v-model="localData.subtitle"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Alt başlık giriniz."
        />
      </div>
      
      <!-- Alt Başlık Yazı Boyutu -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Alt Başlık Yazı Boyutu</label>
        <div class="space-y-2">
          <input 
            v-model="localData.subtitleSize"
            type="range"
            min="10"
            max="24"
            class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
          />
          <div class="flex justify-between text-sm text-gray-500">
            <span>10 px</span>
            <span class="font-medium text-purple-600">{{ localData.subtitleSize || 16 }} px</span>
            <span>24 px</span>
          </div>
        </div>
      </div>
      
      <!-- Background Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Arka Plan Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.backgroundColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.backgroundColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#6B7280"
          />
        </div>
      </div>
      
      <!-- Link -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
        <input 
          v-model="localData.link"
          type="url"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="https://example.com"
        />
      </div>
    </div>
    
    <div v-else-if="component.type === 'image-banner'" class="space-y-4">
      <!-- Görsel Yükle -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Görsel</label>
        <div class="space-y-3">
          <input 
            type="file"
            accept="image/*"
            @change="handleImageUpload"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
          <div v-if="localData.image" class="mt-2">
            <img :src="localData.image" alt="Preview" class="w-full h-32 object-cover rounded-lg" />
          </div>
        </div>
      </div>
      
      <!-- Link -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
        <input 
          v-model="localData.link"
          type="url"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="https://example.com"
        />
      </div>
    </div>
    
    <div v-else-if="component.type === 'triple-banner'" class="space-y-4">
      <div v-for="(banner, index) in localData.banners" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="font-medium text-gray-800 mb-3">Banner {{ index + 1 }}</h4>
        
        <!-- Banner Title -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
          <input 
            v-model="banner.title"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            :placeholder="`Banner ${index + 1} başlığı`"
          />
        </div>
        
        <!-- Subtitle -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Alt Başlık</label>
          <input 
            v-model="banner.subtitle"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            :placeholder="`Banner ${index + 1} alt başlığı`"
          />
        </div>
        
        <!-- Background Color -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Arka Plan Rengi</label>
          <input 
            v-model="banner.backgroundColor"
            type="color"
            class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer"
          />
        </div>
        
        <!-- Link -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
          <input 
            v-model="banner.link"
            type="url"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="https://example.com"
          />
        </div>
      </div>
    </div>

    <!-- Triple Image Banner -->
    <div v-else-if="component.type === 'triple-image-banner'" class="space-y-4">
      <div v-for="(banner, index) in localData.banners" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="font-medium text-gray-800 mb-3">Banner {{ index + 1 }}</h4>
        
        <!-- Image Upload -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Görsel</label>
          <div class="space-y-3">
            <input 
              type="file"
              accept="image/*"
              @change="handleTripleBannerUpload($event, index)"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            />
            <div v-if="banner.image" class="mt-2">
              <img :src="banner.image" alt="Preview" class="w-full h-24 object-cover rounded-lg" />
            </div>
          </div>
          
          <!-- Link -->
          <div class="mt-3">
            <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
            <input 
              v-model="banner.link"
              type="url"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              placeholder="https://example.com"
            />
          </div>
        </div>
      </div>
    </div>
    
    <!-- Scrolling Text -->
    <div v-else-if="component.type === 'scrolling-text'" class="space-y-4">
      <!-- Text -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Metin</label>
        <input 
          v-model="localData.text"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="🎉 Özel Fırsatlar! Hemen Keşfedin! 🎉"
        />
      </div>
      
      <!-- Background Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Arka Plan Rengi</label>
        <input 
          v-model="localData.backgroundColor"
          type="color"
          class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer"
        />
      </div>
      
      <!-- Speed -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Hız (saniye)</label>
        <div class="space-y-2">
          <input 
            v-model.number="localData.speed"
            type="range"
            min="5"
            max="30"
            class="w-full h-2 bg-gradient-to-r from-purple-300 to-purple-500 rounded-lg appearance-none cursor-pointer slider-purple"
            style="background: linear-gradient(to right, #A855F7 0%, #7C3AED 100%);"
          />
          <div class="text-center text-sm text-gray-600">
            {{ localData.speed }} saniye
          </div>
        </div>
      </div>
      
      <!-- Height -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Yükseklik (px)</label>
        <input 
          v-model.number="localData.height"
          type="number"
          min="40"
          max="200"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="60"
        />
      </div>
      
      <!-- Font Size -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Yazı Büyüklüğü (px)</label>
        <input 
          v-model.number="localData.fontSize"
          type="number"
          min="12"
          max="32"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="16"
        />
      </div>
      
      <!-- Text Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Yazı Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.textColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.textColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#FFFFFF"
          />
        </div>
      </div>
      
      <!-- Font Weight -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Yazı Kalınlığı</label>
        <select 
          v-model="localData.fontWeight"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
        >
          <option value="normal">Normal</option>
          <option value="bold">Kalın</option>
          <option value="lighter">İnce</option>
        </select>
      </div>
      
      <!-- Link -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
        <input 
          v-model="localData.link"
          type="url"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="https://example.com"
        />
      </div>
    </div>
    
    <!-- Product Grid 1x1 - Flash Sale -->
    <div v-else-if="component.type === 'product-grid-1x1'" class="space-y-4">
      <!-- Product Selection Info -->
      <div v-if="component.data.selectedProductIndex !== undefined" class="bg-blue-50 border border-blue-200 rounded-lg p-3">
        <div class="flex items-center space-x-2">
          <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
          </svg>
          <span class="text-sm font-medium text-blue-800">
            Ürün {{ component.data.selectedProductIndex + 1 }} ayarları düzenleniyor
          </span>
        </div>
      </div>
      
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Flash İndirim"
        />
      </div>
      
      <!-- Flash Sale Text -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Flash İndirim Metni</label>
        <input 
          v-model="localData.flashText"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Flash İndirim"
        />
      </div>
      
      <!-- Flash Text Emoji -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Flash İndirim Emoji</label>
        <input 
          v-model="localData.flashTextEmoji"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="🔥"
        />
        <p class="text-xs text-gray-500 mt-1">Örnek: 🔥, ⚡, 💥, 🎯</p>
      </div>
      
      <!-- Flash Text Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Flash İndirim Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.flashTextColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.flashTextColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#DC2626"
          />
        </div>
      </div>
      
      <!-- Discount -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Yüzdesi</label>
        <input 
          v-model.number="localData.discount"
          type="number"
          min="0"
          max="100"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="28"
        />
      </div>
      
      <!-- Price -->
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">İndirimli Fiyat</label>
          <input 
            v-model="localData.products[0].price"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="99₺"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Orijinal Fiyat</label>
          <input 
            v-model="localData.originalPrice"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="139₺"
          />
        </div>
      </div>
      
      <!-- Product Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Adı</label>
        <input 
          v-model="localData.products[0].name"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Ürün adı"
        />
      </div>
      
      <!-- Product Image -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Görseli</label>
        <input 
          type="file"
          accept="image/*"
          @change="handleProductImageUpload($event, 0)"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
        />
        <div v-if="localData.products[0].image" class="mt-2">
          <img :src="localData.products[0].image" alt="Preview" class="w-20 h-20 object-cover rounded" />
        </div>
      </div>
      
      <!-- Countdown Date -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Bitiş Tarihi</label>
        <input 
          v-model="localData.countdownDate"
          type="datetime-local"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
        />
      </div>
      
      <!-- Countdown Background Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Sayaç Background</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.countdownBgColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.countdownBgColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="rgba(0, 0, 0, 0.8)"
          />
        </div>
      </div>
      
      <!-- Show Discount Badge -->
      <div>
        <label class="flex items-center space-x-2 cursor-pointer">
          <input 
            v-model="localData.showDiscount"
            type="checkbox"
            class="w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500"
          />
          <span class="text-sm font-medium text-gray-700">Ürün üzerinde indirim oranını göster</span>
        </label>
      </div>
      
      <!-- Discount Badge Color -->
      <div v-if="localData.showDiscount">
        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Badge Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.discountBgColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.discountBgColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#EF4444"
          />
        </div>
      </div>
      
      <!-- Link -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Link URL</label>
        <input 
          v-model="localData.products[0].link"
          type="url"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="https://example.com"
        />
      </div>
      
      <!-- Individual Product Settings -->
      <div v-if="component.data.selectedProductIndex !== undefined" class="border-t pt-4">
        <h4 class="text-sm font-semibold text-gray-800 mb-3">Seçili Ürün Ayarları</h4>
        
        <!-- Product Name -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Adı</label>
          <input 
            v-model="localData.products[component.data.selectedProductIndex].name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Ürün Adı"
          />
        </div>
        
        <!-- Product Price -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Fiyat</label>
          <input 
            v-model="localData.products[component.data.selectedProductIndex].price"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="99₺"
          />
        </div>
        
        <!-- Product Link -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Linki</label>
          <input 
            v-model="localData.products[component.data.selectedProductIndex].link"
            type="url"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="https://example.com"
          />
        </div>
        
        <!-- Product Image -->
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Görseli</label>
          <input 
            @change="uploadImage($event, component.data.selectedProductIndex)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
          <div v-if="localData.products[component.data.selectedProductIndex].image" class="mt-2">
            <img :src="localData.products[component.data.selectedProductIndex].image" alt="Preview" class="w-20 h-20 object-cover rounded" />
          </div>
        </div>
      </div>
    </div>

    <!-- Product Grid 1x2 -->
    <div v-else-if="component.type === 'product-grid-1x2'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz."
        />
      </div>
      
      <!-- Products -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ürünler (1x2)</label>
        <div class="space-y-3">
          <div 
            v-for="(product, index) in localData.products"
            :key="index"
            class="border border-gray-200 rounded-lg p-3"
          >
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Ürün Adı</label>
                <input 
                  v-model="product.name"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">İndirimli Fiyat</label>
                <input 
                  v-model="product.price"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-2">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Orijinal Fiyat</label>
                <input 
                  v-model="product.originalPrice"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Link URL</label>
                <input 
                  v-model="product.link"
                  type="url"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="mt-2">
              <input 
                type="file"
                accept="image/*"
                @change="handleProductImageUpload($event, index)"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              />
              <div v-if="product.image" class="mt-2">
                <img :src="product.image" alt="Preview" class="w-16 h-16 object-cover rounded" />
              </div>
            </div>
            
            <!-- Link -->
            <div class="mt-2">
              <label class="block text-xs text-gray-600 mb-1">Link URL</label>
              <input 
                v-model="product.link"
                type="url"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                placeholder="https://example.com"
              />
            </div>
          </div>
        </div>
      </div>
      
      <!-- Show Discount Badge -->
      <div>
        <label class="flex items-center space-x-2 cursor-pointer">
          <input 
            v-model="localData.showDiscount"
            type="checkbox"
            class="w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500"
          />
          <span class="text-sm font-medium text-gray-700">Ürün üzerinde indirim oranını göster</span>
        </label>
      </div>
      
      <!-- Discount Badge Color -->
      <div v-if="localData.showDiscount">
        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Badge Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.discountBgColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.discountBgColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#EF4444"
          />
        </div>
      </div>
    </div>

    <!-- Product Grid 2x2 -->
    <div v-else-if="component.type === 'product-grid'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz."
        />
      </div>
      
      <!-- Products -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ürünler (2x2)</label>
        <div class="space-y-3">
          <div 
            v-for="(product, index) in localData.products"
            :key="index"
            class="border border-gray-200 rounded-lg p-3"
          >
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Ürün Adı</label>
                <input 
                  v-model="product.name"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">İndirimli Fiyat</label>
                <input 
                  v-model="product.price"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-2">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Orijinal Fiyat</label>
                <input 
                  v-model="product.originalPrice"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Link URL</label>
                <input 
                  v-model="product.link"
                  type="url"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="mt-2">
              <input 
                type="file"
                accept="image/*"
                @change="handleProductImageUpload($event, index)"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              />
              <div v-if="product.image" class="mt-2">
                <img :src="product.image" alt="Preview" class="w-16 h-16 object-cover rounded" />
              </div>
            </div>
            
            <!-- Link -->
            <div class="mt-2">
              <label class="block text-xs text-gray-600 mb-1">Link URL</label>
              <input 
                v-model="product.link"
                type="url"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                placeholder="https://example.com"
              />
            </div>
          </div>
        </div>
      </div>
      
      <!-- Show Discount Badge -->
      <div>
        <label class="flex items-center space-x-2 cursor-pointer">
          <input 
            v-model="localData.showDiscount"
            type="checkbox"
            class="w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500"
          />
          <span class="text-sm font-medium text-gray-700">Ürün üzerinde indirim oranını göster</span>
        </label>
      </div>
      
      <!-- Discount Badge Color -->
      <div v-if="localData.showDiscount">
        <label class="block text-sm font-medium text-gray-700 mb-2">İndirim Badge Rengi</label>
        <div class="flex items-center space-x-3">
          <input 
            v-model="localData.discountBgColor"
            type="color"
            class="w-12 h-8 border border-gray-300 rounded cursor-pointer"
          />
          <input 
            v-model="localData.discountBgColor"
            type="text"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="#EF4444"
          />
        </div>
      </div>
    </div>

    <!-- Product Grid 3x3 -->
    <div v-else-if="component.type === 'product-grid-3x3'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz."
        />
      </div>
      
      <!-- Products -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Ürünler (3x3)</label>
        <div class="space-y-3">
          <div 
            v-for="(product, index) in localData.products"
            :key="index"
            class="border border-gray-200 rounded-lg p-3"
          >
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Ürün Adı</label>
                <input 
                  v-model="product.name"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">İndirimli Fiyat</label>
                <input 
                  v-model="product.price"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-2">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Orijinal Fiyat</label>
                <input 
                  v-model="product.originalPrice"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Link URL</label>
                <input 
                  v-model="product.link"
                  type="url"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div class="mt-2">
              <input 
                type="file"
                accept="image/*"
                @change="handleProductImageUpload($event, index)"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              />
              <div v-if="product.image" class="mt-2">
                <img :src="product.image" alt="Preview" class="w-16 h-16 object-cover rounded" />
              </div>
            </div>
            
            <!-- Link -->
            <div class="mt-2">
              <label class="block text-xs text-gray-600 mb-1">Link URL</label>
              <input 
                v-model="product.link"
                type="url"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                placeholder="https://example.com"
              />
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div v-else-if="component.type === 'category-block'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz."
        />
      </div>
      
      <!-- Categories -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Kategoriler</label>
        <div class="space-y-3">
          <div 
            v-for="(category, index) in localData.categories"
            :key="index"
            class="border border-gray-200 rounded-lg p-3"
          >
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Kategori Adı</label>
                <input 
                  v-model="category.name"
                  type="text"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
              <div>
                <input 
                  type="file"
                  accept="image/*"
                  @change="handleCategoryImageUpload($event, index)"
                  class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                />
              </div>
            </div>
            <div v-if="category.image" class="mt-2">
              <img :src="category.image" alt="Preview" class="w-16 h-16 object-cover rounded" />
            </div>
            
            <!-- Link -->
            <div class="mt-2">
              <label class="block text-xs text-gray-600 mb-1">Link URL</label>
              <input 
                v-model="category.link"
                type="url"
                class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
                placeholder="https://example.com"
              />
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Category Block 3x3 -->
    <div v-else-if="component.type === 'category-block-3x3'" class="space-y-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz"
        />
      </div>
      
      <div v-for="(category, index) in localData.categories" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-gray-700 mb-3">Kategori {{ index + 1 }}</h4>
        <div class="space-y-3">
          <input 
            v-model="category.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Kategori adı"
          />
          <input 
            @change="handleCategoryImageUpload($event, index)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
        </div>
      </div>
    </div>

    <!-- Category Block 4x4 -->
    <div v-else-if="component.type === 'category-block-4x4'" class="space-y-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz"
        />
      </div>
      
      <div v-for="(category, index) in localData.categories" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-gray-700 mb-3">Kategori {{ index + 1 }}</h4>
        <div class="space-y-3">
          <input 
            v-model="category.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Kategori adı"
          />
          <input 
            @change="handleCategoryImageUpload($event, index)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
        </div>
      </div>
    </div>

    <!-- Category Block 3x3 -->
    <div v-else-if="component.type === 'category-block-3x3'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz"
        />
      </div>
      
      <div v-for="(category, index) in localData.categories" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-gray-700 mb-3">Kategori {{ index + 1 }}</h4>
        <div class="space-y-3">
          <input 
            v-model="category.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Kategori adı"
          />
          <input 
            @change="handleCategoryImageUpload($event, index)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
        </div>
      </div>
    </div>

    <!-- Category Block 4x4 -->
    <div v-else-if="component.type === 'category-block-4x4'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz"
        />
      </div>
      
      <div v-for="(category, index) in localData.categories" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-gray-700 mb-3">Kategori {{ index + 1 }}</h4>
        <div class="space-y-3">
          <input 
            v-model="category.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Kategori adı"
          />
          <input 
            @change="handleCategoryImageUpload($event, index)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
        </div>
      </div>
    </div>

    <!-- Category Block 1x2 -->
    <div v-else-if="component.type === 'category-block-1x2'" class="space-y-4">
      <!-- Title -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Başlık</label>
        <input 
          v-model="localData.title"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          placeholder="Başlık giriniz"
        />
      </div>
      
      <div v-for="(category, index) in localData.categories" :key="index" class="border border-gray-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-gray-700 mb-3">Kategori {{ index + 1 }}</h4>
        <div class="space-y-3">
          <input 
            v-model="category.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            placeholder="Kategori adı"
          />
          <input 
            @change="handleCategoryImageUpload($event, index)"
            type="file"
            accept="image/*"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          />
        </div>
      </div>
    </div>

    <!-- Navbar Settings -->
    <div v-else-if="component.type === 'navbar'" class="space-y-4">
      <!-- Navbar Toggle -->
      <label class="flex items-center justify-between cursor-pointer">
        <span class="text-sm font-medium text-gray-700">Navbar Göster</span>
        <input 
          type="checkbox" 
          v-model="localData.showNavbar"
          class="w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500"
        />
      </label>
      
      <!-- Navbar Settings -->
      <div v-if="localData.showNavbar" class="space-y-3">
        <h4 class="text-sm font-semibold text-gray-700">Navbar Ayarları</h4>
        <div v-for="(button, index) in localData.buttons" :key="button.id" class="space-y-2">
          <div class="flex items-center space-x-2">
            <div class="w-6 h-6 rounded-full" :style="{ backgroundColor: button.color }"></div>
            <span class="text-sm font-medium text-gray-700">Buton {{ index + 1 }}</span>
          </div>
          <div class="space-y-2">
            <input 
              v-model="button.text"
              type="text"
              class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              placeholder="Buton adı"
            />
            <div class="grid grid-cols-2 gap-2">
              <select 
                v-model="button.icon"
                class="px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              >
                <option value="home">🏠 Ana Sayfa</option>
                <option value="heart">❤️ Favoriler</option>
                <option value="shopping-cart">🛒 Sepet</option>
                <option value="user">👤 Profil</option>
                <option value="search">🔍 Ara</option>
                <option value="menu">☰ Menü</option>
                <option value="bell">🔔 Bildirim</option>
                <option value="star">⭐ Yıldız</option>
              </select>
              <input 
                v-model="button.color"
                type="color"
                class="w-full h-8 border border-gray-300 rounded cursor-pointer"
              />
            </div>
            
            <!-- Link -->
            <input 
              v-model="button.link"
              type="url"
              class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-1 focus:ring-purple-500"
              placeholder="https://example.com"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Divider Settings -->
    <div v-else-if="component.type === 'divider'" class="space-y-4">
      <!-- Height -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Yükseklik (px)</label>
        <input 
          v-model.number="localData.height"
          type="number"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
          min="10"
          max="100"
        />
      </div>
      
      <!-- Color -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Renk</label>
        <input 
          v-model="localData.color"
          type="color"
          class="w-full h-12 border border-gray-300 rounded-lg cursor-pointer"
        />
      </div>
    </div>

    <div v-else class="text-center text-gray-400 py-8">
      <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
          <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <p>Bu bileşen için ayarlar henüz hazırlanmadı</p>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ComponentSettings',
  props: {
    component: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      localData: { ...this.component.data }
    }
  },
  mounted() {
    console.log('🔍 ComponentSettings mounted for type:', this.component.type)
    console.log('🔍 Component ID:', this.component.id)
    console.log('🔍 Component data:', this.component.data)
    console.log('🔍 Local data initialized:', this.localData)
    console.log('🔍 Settings panel should show for:', this.component.type)
    console.log('🔄 Component frame reset and ready!')
  },
  watch: {
    // Component değiştiğinde localData'yı sıfırla
    component: {
      handler(newComponent, oldComponent) {
        if (newComponent && newComponent.id !== oldComponent?.id) {
          console.log('🔄 Component changed, resetting localData')
          console.log('🔄 Old component:', oldComponent?.type, oldComponent?.id)
          console.log('🔄 New component:', newComponent.type, newComponent.id)
          
          // LocalData'yı yeni component'in data'sı ile sıfırla
          this.localData = { ...newComponent.data }
          console.log('🔄 LocalData reset:', this.localData)
        }
      },
      immediate: false,
      deep: true
    },
    
    localData: {
      handler(newData) {
        this.$emit('update-component', this.component.id, newData)
      },
      deep: true
    }
  },
  methods: {
    async handleImageUpload(event) {
      const file = event.target.files[0]
      if (!file) return
      
      console.log('📸 Starting image upload for banner...')
      console.log('📸 Component type:', this.component.type)
      console.log('📸 Local data before upload:', this.localData)
      
      try {
        // Show preview immediately
        const reader = new FileReader()
        reader.onload = (e) => {
          this.localData.image = e.target.result
          console.log('✅ Base64 preview set')
        }
        reader.readAsDataURL(file)
        
        // Upload to server
        const formData = new FormData()
        formData.append('image', file)
        
        console.log('📤 Uploading to /layout/upload-image...')
        const response = await axios.post('/layout/upload-image', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        
        console.log('📤 Upload response:', response.data)
        
        if (response.data.url) {
          this.localData.image = response.data.url
          console.log('✅ Image uploaded successfully:', response.data.url)
          console.log('📸 Local data after upload:', this.localData)
        } else if (response.data.ok && response.data.url) {
          this.localData.image = response.data.url
          console.log('✅ Image uploaded successfully (alternative format):', response.data.url)
          console.log('📸 Local data after upload:', this.localData)
        } else {
          console.error('❌ No URL in response:', response.data)
        }
      } catch (error) {
        console.error('❌ Upload failed:', error)
        console.error('❌ Error details:', {
          message: error.message,
          response: error.response?.data,
          status: error.response?.status
        })
        alert('Görsel yüklenemedi: ' + error.message)
      }
    },
    
    async handleTripleBannerUpload(event, bannerIndex) {
      const file = event.target.files[0]
      if (!file) return
      
      try {
        // Show preview immediately
        const reader = new FileReader()
        reader.onload = (e) => {
          this.localData.banners[bannerIndex].image = e.target.result
        }
        reader.readAsDataURL(file)
        
        // Upload to server
        const formData = new FormData()
        formData.append('image', file)
        
        const response = await axios.post('/layout/upload-image', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        
        if (response.data.url) {
          this.localData.banners[bannerIndex].image = response.data.url
          console.log('✅ Triple banner image uploaded:', response.data.url)
        }
      } catch (error) {
        console.error('❌ Upload failed:', error)
        alert('Görsel yüklenemedi: ' + error.message)
      }
    },
    
    async handleProductImageUpload(event, productIndex) {
      const file = event.target.files[0]
      if (!file) return
      
      try {
        // Show preview immediately
        const reader = new FileReader()
        reader.onload = (e) => {
          this.localData.products[productIndex].image = e.target.result
        }
        reader.readAsDataURL(file)
        
        // Upload to server
        const formData = new FormData()
        formData.append('image', file)
        
        const response = await axios.post('/layout/upload-image', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        
        if (response.data.url) {
          this.localData.products[productIndex].image = response.data.url
          console.log('✅ Product image uploaded:', response.data.url)
        }
      } catch (error) {
        console.error('❌ Upload failed:', error)
        alert('Görsel yüklenemedi: ' + error.message)
      }
    },
    
    async handleCategoryImageUpload(event, categoryIndex) {
      const file = event.target.files[0]
      if (!file) return
      
      try {
        // Show preview immediately
        const reader = new FileReader()
        reader.onload = (e) => {
          this.localData.categories[categoryIndex].image = e.target.result
        }
        reader.readAsDataURL(file)
        
        // Upload to server
        const formData = new FormData()
        formData.append('image', file)
        
        const response = await axios.post('/layout/upload-image', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        
        if (response.data.url) {
          this.localData.categories[categoryIndex].image = response.data.url
          console.log('✅ Category image uploaded:', response.data.url)
        }
      } catch (error) {
        console.error('❌ Upload failed:', error)
        alert('Görsel yüklenemedi: ' + error.message)
      }
    },
    
    async uploadImage(event, productIndex) {
      // handleProductImageUpload metodunu kullan
      await this.handleProductImageUpload(event, productIndex)
    }
  }
}
</script>

<style scoped>
.component-settings {
  font-family: 'Inter', sans-serif;
}

.slider::-webkit-slider-thumb {
  appearance: none;
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #8B5CF6;
  cursor: pointer;
  border: 2px solid #fff;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.slider::-moz-range-thumb {
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #8B5CF6;
  cursor: pointer;
  border: 2px solid #fff;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>