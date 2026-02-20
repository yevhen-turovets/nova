<template>
    <span>{{ fieldValue }}</span>
</template>

<script>
export default {
    props: ['resourceName', 'field'],

    mounted() {
        console.log(this.field, 'INDEX')
    },

    computed: {
        fieldValue() {
            if (this.field.fields[0].value && this.field.fields[1].value) {
                return `${this.field.fields[0].value}, ${this.field.fields[1].value}`
            }
            return '-'
        },
    }
}
</script>
