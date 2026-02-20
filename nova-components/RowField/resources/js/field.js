import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
    // app.component('index-row-field', IndexField)
    // app.component('detail-row-field', DetailField)
    app.component('form-row-field', FormField)
})
