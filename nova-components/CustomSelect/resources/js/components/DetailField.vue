<template>
    <PanelItem :index="index" :field="transformedField"/>
</template>

<script>
export default {
    props: ['index', 'resource', 'resourceName', 'resourceId', 'field'],
    computed: {
        transformedField() {
            return {
                ...this.field,
                value: this.field.asHtml ? this.field.items.find(elem => elem.value === this.field.value)?.html : this.field.value
            };
        },
    },
}
</script>
