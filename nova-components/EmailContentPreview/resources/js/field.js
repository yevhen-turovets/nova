import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-email-content-preview', IndexField)
  app.component('detail-email-content-preview', DetailField)
  app.component('form-email-content-preview', FormField)
})
