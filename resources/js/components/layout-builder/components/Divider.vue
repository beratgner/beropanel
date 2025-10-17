<template>
  <div class="divider-component transition-all duration-200 hover:shadow-lg">
    <div 
      class="w-full"
      :style="{ 
        height: data.height + 'px', 
        backgroundColor: data.color 
      }"
    ></div>
  </div>
</template>

<script>
export default {
  name: 'Divider',
  props: {
    data: {
      type: Object,
      required: true,
      default: () => ({
        height: 20,
        color: '#E5E7EB'
      })
    },
    componentId: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      // isSelected removed - will be computed
    }
  },
  computed: {
    isSelected() {
      // Check if this component is selected by parent
      const parent = this.$parent
      if (!parent || !parent.selectedComponent) return false
      return parent.selectedComponent.id === this.componentId
    }
  },
  watch: {
    data: {
      handler(newData) {
        this.$emit('update-component', this.componentId, newData)
      },
      deep: true
    }
  },
  methods: {
  }
}
</script>

<style scoped>
.divider-component {
  font-family: 'Inter', sans-serif;
}
</style>
