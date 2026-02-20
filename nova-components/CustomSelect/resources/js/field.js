import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'


Nova.booting((app, store) => {
    app.component('index-custom-select', IndexField)
    app.component('detail-custom-select', DetailField)
    app.component('form-custom-select', FormField)
})
