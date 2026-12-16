import { resolve } from 'path'
 
export default {
  root: resolve(__dirname, 'src'),   // aquí está index.html
  build: { outDir: '../dist' },      // aquí deja la web final
  server: { port: 8080 },            // http://localhost:8080
  css: {
    preprocessorOptions: {
      scss: {
        // Bootstrap 5.3 aún usa @import y Sass avisa: no es un error
        silenceDeprecations: [
          'import', 'mixed-decls', 'color-functions', 'global-builtin',
        ],
      },
    },
  },
}