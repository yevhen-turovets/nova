<template>
    <DefaultField
        :field="currentField"
        :errors="errors"
        :show-help-text="showHelpText"
        :full-width-content="fullWidthContent"
    >
        <template #field>
            <!-- Select Input Field -->
            <SelectInput
                :id="field.attribute"
                :dusk="field.attribute"
                :selected="value"
                @change="handleChange"
                class="w-full"
                :has-error="hasError"
                :options="items"
                :disabled="currentlyIsReadonly"
                :as-html="asHtml"
                :placeholder="placeholder"
            >
            </SelectInput>
        </template>
    </DefaultField>
</template>

<script>
import find from 'lodash/find'
import first from 'lodash/first'
import isNil from 'lodash/isNil'
import {DependentFormField, HandlesValidationErrors} from 'laravel-nova'
import SelectInput from './SelectInput.vue'


export default {
    components: {SelectInput},
    mixins: [HandlesValidationErrors, DependentFormField],
    props: ['field'],

    data: () => ({
        search: '',
        selectedOption: null,
        items: [],
        asHtml: false
    }),

    created() {
        this.items = this.field.items
        this.asHtml = this.field.asHtml ?? false
        if (this.filled(this.field.value)) {
            let selectedOption = find(
                this.field.items,
                v => v.value == this.field.value
            )

            this.$nextTick(() => {
                this.selectOption(selectedOption)
            })
        }
    },

    methods: {

        filled(value) {
            return Boolean(!isNil(value) && value !== '')
        },
        /**
         * Return the field default value.
         */
        fieldDefaultValue() {
            return null
        },

        /**
         * Provide a function that fills a passed FormData object with the
         * field's internal value attribute. Here we are forcing there to be a
         * value sent to the server instead of the default behavior of
         * `this.value || ''` to avoid loose-comparison issues if the keys
         * are truthy or falsey
         */
        fill(formData) {
            this.fillIfVisible(formData, this.fieldAttribute, this.value ?? '')
        },

        /**
         * Set the search string to be used to filter the select field.
         */
        performSearch(event) {
            this.search = event
        },

        /**
         * Clear the current selection for the field.
         */
        clearSelection() {
            this.selectedOption = null
            this.value = this.fieldDefaultValue()

            if (this.field) {
                this.emitFieldValueChange(this.fieldAttribute, this.value)
            }
        },

        /**
         * Select the given option.
         */
        selectOption(option) {
            if (isNil(option)) {
                this.clearSelection()
                return
            }

            this.selectedOption = option
            this.value = option.id

            if (this.field) {
                this.emitFieldValueChange(this.fieldAttribute, this.value)
            }
        },

        /**
         * Handle the selection change event.
         */
        handleChange(value) {
            const findValue = value.value ?? value
            let selectedOption = find(
                this.currentField.items,
                v => v.value == findValue
            )

            this.selectOption(selectedOption)
        },

        /**
         * Handle on synced field.
         */
        onSyncedField() {
            let currentSelectedOption = null
            let hasValue = false

            if (this.selectedOption) {
                hasValue = true
                currentSelectedOption = find(
                    this.currentField.items,
                    v => v.value == this.field.value
                )
            }

            let selectedOption = find(
                this.currentField.items,
                v => v.value == this.field.value
            )

            if (isNil(currentSelectedOption)) {
                this.clearSelection()

                if (this.currentField.value) {
                    this.selectOption(selectedOption)
                } else if (hasValue && !this.currentField.nullable) {
                    this.selectOption(first(this.currentField.options))
                }

                return
            } else if (
                currentSelectedOption &&
                selectedOption &&
                ['create', 'attach'].includes(this.editMode)
            ) {
                this.selectOption(selectedOption)

                return
            }

            this.selectOption(currentSelectedOption)
        },
    },

    computed: {
        /**
         * Determine if the related resources is searchable
         */
        isSearchable() {
            return this.currentField.searchable
        },

        /**
         * Return the field options filtered by the search string.
         */
        filteredOptions() {
            return this.currentField.options.filter(option => {
                return (
                    option.label
                        .toString()
                        .toLowerCase()
                        .indexOf(this.search.toLowerCase()) > -1
                )
            })
        },

        /**
         * Return the placeholder text for the field.
         */
        placeholder() {
            return this.currentField.placeholder || this.__('Choose an option')
        },

        /**
         * Determine if the field has a non-empty value.
         */
        hasValue() {
            return Boolean(
                !(this.value === undefined || this.value === null || this.value === '')
            )
        },
    },
}
</script>
