<template>
    <DefaultField
        :field="field"
        :errors="errors"
        :show-help-text="showHelpText"
        :full-width-content="fullWidthContent"
    >
        <template #field>
            <div class="flex items-center gap-3">
                <input
                    :id="field.attribute"
                    type="checkbox"
                    :class="'custom-color'"
                    :style.unchecked="'background-color:#0C52E9;'"
                    :placeholder="field.name"
                    v-model="value"
                    v-bind:true-value="1"
                    v-bind:false-value="0"
                    :disabled="isDisabled"
                />
                <span class="field-name">
                    {{ field.name }}
                </span>
            </div>
        </template>
    </DefaultField>
</template>


<script>
import {FormField, HandlesValidationErrors} from 'laravel-nova'

export default {
    mixins: [FormField, HandlesValidationErrors],

    props: ['resourceName', 'resourceId', 'field'],


    methods: {
        /*
        * Set the initial, internal value for the field.
        */
        computed: {
            isDisabled() {
                if (this.field.extraAttributes && this.field.extraAttributes.readonly) {
                    this.field.color = '#DADFE4';
                    return true;
                }
                return false;
            },
        },
        setInitialValue() {
            this.value = this.field.value === '1' || this.field.value === 1 || this.field.value === true ? 1 : 0;
        },
        /**
         * Fill the given FormData object with the field's internal value.
         */
        fill(formData) {
            formData.append(this.field.attribute, this.value === 1 ? 1 : 0);
        },
    },


}
</script>
