<template>
    <span v-if="field.asHtml" v-html="fieldValue"></span>
    <span v-else>{{ fieldValue }}</span>
</template>

<script>
export default {
    props: ['resourceName', 'field'],

    computed: {
        fieldValue() {
            return this.field.asHtml ? this.field.items.find(elem => elem.value === this.field.value)?.html : this.field.value
        },
    }
}
</script>
