<template>
  <div class="triple-banner-component w-full">
    <div class="grid grid-cols-3 gap-3">
      <div
        v-for="(banner, index) in banners"
        :key="index"
        class="banner-item relative h-32 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer"
        :style="{
          backgroundImage: banner.image ? `url(${banner.image})` : 'none',
          backgroundColor: banner.backgroundColor || '#6B7280',
          backgroundSize: 'cover',
          backgroundPosition: 'center'
        }"
      >
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

        <!-- Content -->
        <div class="absolute inset-0 flex flex-col justify-end p-3">
          <div class="text-white">
            <h3 class="text-sm font-semibold mb-1 leading-tight">
              {{ banner.title || `Banner ${index + 1}` }}
            </h3>
            <p class="text-xs opacity-90 leading-relaxed">
              {{ banner.subtitle || 'Subtitle' }}
            </p>
          </div>
        </div>

        <!-- Placeholder when no image -->
        <div
          v-if="!banner.image"
          class="absolute inset-0 flex flex-col items-center justify-center text-white/70 hover:text-white/90 transition"
          @click="() => $refs[`fileInput_${index}`].click()"
        >
          <svg
            class="w-8 h-8 mb-1 opacity-70"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.5"
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
            ></path>
          </svg>
          <p class="text-xs font-medium">Upload</p>
        </div>

        <!-- Hidden file input -->
        <input
          type="file"
          :ref="`fileInput_${index}`"
          class="hidden"
          accept="image/*"
          @change="(e) => handleImageUpload(e, index)"
        />

        <!-- Small preview edit button -->
        <button
          v-if="banner.image"
          @click="() => $refs[`fileInput_${index}`].click()"
          class="absolute top-2 right-2 text-[10px] bg-white/80 hover:bg-white text-gray-800 px-2 py-[2px] rounded shadow-sm transition"
        >
          Replace
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'TripleBannerComponent',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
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
      })
    }
  },
  emits: ['update-component'],
  computed: {
    banners() {
      return this.data.banners || [];
    }
  },
  methods: {
    updateComponent() {
      this.$emit('update-component', {
        ...this.data,
        banners: this.banners
      });
    },
    async handleImageUpload(e, index) {
      const file = e.target.files[0];
      if (!file) return;

      // 👁 Base64 preview immediately
      const reader = new FileReader();
      reader.onload = (event) => {
        this.banners[index].image = event.target.result;
        this.updateComponent();
      };
      reader.readAsDataURL(file);

      // 📤 Upload to backend
      const formData = new FormData();
      formData.append('image', file);

      try {
        const res = await axios.post('/api/layout/upload-image', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        });

        if (res.data.url) {
          this.banners[index].image = res.data.url;
          this.updateComponent();
          console.log(`✅ Banner ${index + 1} uploaded:`, res.data.url);
        } else {
          console.warn('⚠️ Upload response missing URL:', res.data);
        }
      } catch (err) {
        console.error('❌ Upload failed:', err);
        alert('Upload failed: ' + err.message);
      }
    }
  }
};
</script>

<style scoped>
.banner-item {
  min-height: 128px;
  background-size: cover;
  background-position: center;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.banner-item:hover {
  transform: translateY(-2px);
}
</style>