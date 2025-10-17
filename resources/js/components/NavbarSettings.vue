<template>
  <div class="navbar-settings space-y-4">
    <div class="space-y-4">
      <div
        v-for="(button, index) in localConfig.buttons"
        :key="button.id"
        class="border border-gray-200 rounded-lg p-4"
      >
        <h4 class="text-sm font-medium text-gray-700 mb-3">Button {{ index + 1 }}</h4>
        
        <div class="space-y-3">
          <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Icon</label>
            <select
              v-model="button.icon"
              @change="updateConfig"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
            >
              <option value="home">Home</option>
              <option value="heart">Favorites</option>
              <option value="shopping-cart">Cart</option>
              <option value="user">Profile</option>
              <option value="search">Search</option>
              <option value="settings">Settings</option>
              <option value="bell">Notifications</option>
              <option value="star">Star</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Text</label>
            <input
              v-model="button.text"
              @input="updateConfig"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
              placeholder="Button text"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Color</label>
            <input
              v-model="button.color"
              @input="updateConfig"
              type="color"
              class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer"
            />
          </div>

          <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Link</label>
            <input
              v-model="button.link"
              @input="updateConfig"
              type="url"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
              placeholder="/path"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { reactive, watch } from 'vue'

export default {
  name: 'NavbarSettings',
  props: {
    config: {
      type: Object,
      required: true
    }
  },
  emits: ['update'],
  setup(props, { emit }) {
    const localConfig = reactive({ ...props.config })

    // Watch for config changes
    watch(() => props.config, (newConfig) => {
      Object.assign(localConfig, newConfig)
    }, { deep: true })

    const updateConfig = () => {
      emit('update', { ...localConfig })
    }

    return {
      localConfig,
      updateConfig
    }
  }
}
</script>
