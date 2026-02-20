import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-switch', IndexField)
  app.component('detail-switch', DetailField)
  app.component('form-switch', FormField)
})
