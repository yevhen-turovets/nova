<template>
    <div class="flex flex-col md:flex-row py-5">
        <div class="w-full @md/modal:mt-2  md:w-1/5 @md/modal:w-1/5"><label
            class="inline-block leading-tight space-x-1 component-form-label">
            <span>{{ field.name }}</span>
            <span v-if="field.required" class="text-red-500 text-sm">*</span>
        </label>
        </div>
        <div class="flex flex-col md:flex-row md:items-center md:w-3/5 gap-8 fields" :class="{
            'without-labels' : withoutLabels
        }">
            <template
                v-for="(field, index) in fields"
                :key="`${field.uniqueKey}-${index}`"
            >
                <component
                    :is="`form-${field.component}`"
                    ref="fields"
                    :errors="validationErrors"
                    :field="field"
                    :form-unique-id="formUniqueId"
                    :related-resource-id="relatedResourceId"
                    :related-resource-name="relatedResourceName"
                    :resource-id="resourceId"
                    :resource-name="resourceName"
                    :show-help-text="field.helpText != null"
                    :shown-via-new-relation-modal="shownViaNewRelationModal"
                    :via-relationship="viaRelationship"
                    :via-resource="viaResource"
                    :via-resource-id="viaResourceId"
                    @input="forceInputEvent(field.attribute, $event)"
                />
            </template>
        </div>
    </div>
</template>

<script>
import {FormField, HandlesValidationErrors} from 'laravel-nova'

export default {
    mixins: [FormField, HandlesValidationErrors],
    props: ['resourceName', 'resourceId', 'field', 'validationErrors', 'formUniqueId'],

    mounted() {
        this.formState = this.field.fields.reduce((acc, field) => {
            if (field.attribute) {
                acc[field.attribute] = field
            }
            return acc;
        }, {});
    },

    data() {
        return {
            fields: this.field.fields,
            withoutLabels: this.field.withoutLabels ?? false,
            errors: this.validationErrors,
            formState: {}
        }
    },


    methods: {
        forceInputEvent(attribute, event) {
            this.formState[attribute] = {
                ...this.formState[attribute],
                value: event.target.type === 'checkbox' ? event.target.checked : event.target.value
            }
            console.log(this.formState, 'state')
        },

        fill(formData) {

            Object.entries(this.formState).forEach(([attribute, field]) => {
                let value = field.value
                if (field.component === 'switch') {
                    value = field.value ? 1 : 0
                }

                this.fillIfVisible(formData, attribute, value);
            })
        },

    },
}
</script>
