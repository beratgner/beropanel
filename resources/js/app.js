console.log('🚀 App.js starting to load...');

try {
  import('./bootstrap').then(() => {
    console.log('✅ Bootstrap loaded');
    
    import('vue').then(({ createApp }) => {
      console.log('✅ Vue imported');
      
      import('./components/layout-builder/LayoutBuilder.vue').then(({ default: LayoutBuilder }) => {
        console.log('✅ LayoutBuilder component imported');
        
        // Initialize Vue 3 app
        const app = createApp(LayoutBuilder);
        app.config.compilerOptions.delimiters = ['[[', ']]'];
        console.log('✅ Vue app created');
        
        console.log('🔍 Looking for #layout-builder-app...');
        const appElement = document.querySelector('#layout-builder-app');
        console.log('🔍 #layout-builder-app found:', !!appElement);
        console.log('🔍 #layout-builder-app element:', appElement);
        
        if (appElement) {
          console.log('✅ Mounting Vue app to #layout-builder-app');
          app.mount('#layout-builder-app');
          console.log('✅ Vue app mounted successfully');
        } else {
          console.error('❌ #layout-builder-app not found! Cannot mount Vue app.');
          console.log('🔍 Available elements with id:', document.querySelectorAll('[id]'));
        }
      }).catch(err => {
        console.error('❌ Failed to import LayoutBuilder:', err);
      });
    }).catch(err => {
      console.error('❌ Failed to import Vue:', err);
    });
  }).catch(err => {
    console.error('❌ Failed to import bootstrap:', err);
  });
} catch (error) {
  console.error('❌ App.js failed to load:', error);
}
