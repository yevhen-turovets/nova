import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-expand-collapse-field', IndexField)
  app.component('detail-expand-collapse-field', DetailField)
  app.component('form-expand-collapse-field', FormField)
})
