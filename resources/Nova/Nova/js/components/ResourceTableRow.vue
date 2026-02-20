<template>
    <tr
        v-show="((resource.fields[3]?.value === null && (resource.fields[3]?.attribute === 'parent_id')) || !(resourceName === 'categories' || resourceName === 'email-templates'))"
        :data-parent-id="`${resource.fields[3]?.value || ''}`" :data-pivot-id="resource.id.pivotValue"
        :dusk="`${resource.id.value}-row`" ref="rows" class="group"
        :class="{
      'parent-id': true,
      [`parent-id-${resource.fields[3]?.value || ''}`]: resource.fields[3] !== undefined,
      [`main-parent-id-${resource.fields[6]?.value || ''}`]: resource.fields[6] !== undefined,
      'divide-x divide-gray-100 dark:divide-gray-700': shouldShowColumnBorders,
      'has-subcategories': resource.fields[5]?.value,
      'has-parent-category': resource.fields[3]?.value,
      'depth-2': resource.fields[4]?.value === 2,
      'last-child': findParentAndCheckLastChild(),
    }" @click.stop.prevent="handleClick">
        <!-- Resource Selection Checkbox -->
        <td v-if="shouldShowCheckboxes" :class="{
      'py-2': !shouldShowTight,
      'cursor-pointer': resource.authorizedToView,
    }" class="w-[1%] white-space-nowrap pl-5 pr-5 dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900"
            @click.stop>
            <Checkbox v-if="shouldShowCheckboxes" @change="toggleSelection" :model-value="checked"
                      :dusk="`${resource.id.value}-checkbox`"
                      :aria-label="__('Select Resource :title', { title: resource.title })"
                      style="
            display: flex;
            align-items: center;
            height: 100%;
        "/>
        </td>

        <!-- Fields -->
        <td v-for="(field, index) in resource.fields"
            v-show="(resourceName !== 'categories' && resourceName !== 'email-templates') ||
         (field.attribute !== 'parent_id' && field.attribute !== 'depth' &&
          field.name !== 'subcategories' && field.name !== 'main_parent_id')"

            :key="field.uniqueKey" :class="{
        'px-6': index === 0 && !shouldShowCheckboxes,
        'px-2': index !== 0 || shouldShowCheckboxes,
        'py-2': !shouldShowTight,
        'whitespace-nowrap': !field.wrapping,
        'cursor-pointer': clickableRow,
        'open-subcategories': showHiddenRows,
      }" class="dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
      <span
          v-if="(field.name == 'Category Name' && resourceName == 'categories') || (field.name == 'Template Name' && resourceName == 'email-templates')"
          style="display: inline-block; vertical-align: middle; margin-right: 5px;"
          :style="{ marginLeft: resource.fields[5].value ? `${40 * resource.fields[4].value}px` : `${(40 * resource.fields[4].value) - 20}px` }"
          class="toggle">
        <button @click.stop="toggleRows" v-if="resource.fields[5].value">
          <svg v-if="showHiddenRows" class="shrink-0 transform rtl:rotate-90" style="z-index: 2; position: relative;"
               width="20"
               height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="20" height="20" rx="10" fill="#CEDCF9"/>
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M14.7698 12.7906C14.4713 13.0777 13.9965 13.0684 13.7094 12.7698L10 8.83208L6.29062 12.7698C6.00353 13.0684 5.52875 13.0777 5.23017 12.7906C4.93159 12.5035 4.92228 12.0287 5.20937 11.7302L9.45937 7.23017C9.60078 7.08311 9.79599 7 10 7C10.204 7 10.3992 7.08311 10.5406 7.23017L14.7906 11.7302C15.0777 12.0287 15.0684 12.5035 14.7698 12.7906Z"
                  fill="#0C52E9"/>
          </svg>
          <svg v-else class="shrink-0 transform" width="20" height="20" viewBox="0 0 20 20"
               fill="none" xmlns="http://www.w3.org/2000/svg" style="z-index: 2;">
            <rect width="20" height="20" rx="10" fill="#E5E7EA"/>
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M5.23017 7.20938C5.52875 6.92228 6.00353 6.93159 6.29063 7.23017L10 11.1679L13.7094 7.23017C13.9965 6.93159 14.4713 6.92228 14.7698 7.20938C15.0684 7.49647 15.0777 7.97125 14.7906 8.26983L10.5406 12.7698C10.3992 12.9169 10.204 13 10 13C9.79599 13 9.60078 12.9169 9.45938 12.7698L5.20938 8.26983C4.92228 7.97125 4.93159 7.49647 5.23017 7.20938Z"
                  fill="#676E76"/>
          </svg>
        </button>
      </span>
            <span
                :style="field.name === 'Product Image' ? 'display: block; width: 64px;' : 'display: inline-block; vertical-align: middle;'">
        <span v-if="field.name === 'Product Image' && field.value === null" style="
            display: block;
            width: 64px;
            background-color: #EFF1F3;
            height: 38px;
            border-radius: 8px;
        ">
            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 120 120" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M33.2503 38.4816C33.2603 37.0472 34.4199 35.8864 35.8543 35.875H83.1463C84.5848 35.875 85.7503 37.0431 85.7503 38.4816V80.5184C85.7403 81.9528 84.5807 83.1136 83.1463 83.125H35.8543C34.4158 83.1236 33.2503 81.957 33.2503 80.5184V38.4816ZM80.5006 41.1251H38.5006V77.8751L62.8921 53.4783C63.9172 52.4536 65.5788 52.4536 66.6039 53.4783L80.5006 67.4013V41.1251ZM43.75 51.6249C43.75 54.5244 46.1005 56.8749 49 56.8749C51.8995 56.8749 54.25 54.5244 54.25 51.6249C54.25 48.7254 51.8995 46.3749 49 46.3749C46.1005 46.3749 43.75 48.7254 43.75 51.6249Z"
                      fill="#687787"/>
            </svg>
        </span>
        <component v-else :is="'index-' + field.component" :class="`text-${field.textAlign}`" :field="field"
                   :resource="resource" :resource-name="resourceName" :via-resource="viaResource"
                   :via-resource-id="viaResourceId"/>
      </span>
        </td>

        <td :class="{
      'py-2': !shouldShowTight,
      'cursor-pointer': resource.authorizedToView,
    }"
            class="px-2 w-[1%] white-space-nowrap align-middle dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
            <div class="flex items-center justify-end space-x-0 text-gray-400">
                <InlineActionDropdown v-if="shouldShowActionDropdown" :actions="availableActions"
                                      :endpoint="actionsEndpoint"
                                      :resource="resource" :resource-name="resourceName"
                                      :via-many-to-many="viaManyToMany"
                                      :via-resource="viaResource" :via-resource-id="viaResourceId"
                                      :via-relationship="viaRelationship"
                                      @actionExecuted="$emit('actionExecuted')" @show-preview="navigateToPreviewView"/>

                <!-- View Resource Link -->
                <Link v-if="authorizedToViewAnyResources" :as="!resource.authorizedToView ? 'button' : 'a'"
                      v-tooltip.click="__('View')" :aria-label="__('View')"
                      :dusk="`${resource['id'].value}-view-button`"
                      :href="viewURL" class="inline-flex items-center justify-center h-9 w-9" :class="resource.authorizedToView
            ? 'text-gray-500 dark:text-gray-400 hover:[&:not(:disabled)]:text-primary-500 dark:hover:[&:not(:disabled)]:text-primary-500'
            : 'disabled:cursor-not-allowed disabled:opacity-50'
            " :disabled="!resource.authorizedToView" @click.stop>
        <span class="flex items-center gap-1">
          <span>
            <Icon name="eye" type="outline"/>
          </span>
        </span>
                </Link>

                <!-- Edit Button -->
                <Link v-if="authorizedToUpdateAnyResources" :as="!resource.authorizedToUpdate ? 'button' : 'a'"
                      v-tooltip.click="viaManyToMany ? __('Edit Attached') : __('Edit')"
                      :aria-label="viaManyToMany ? __('Edit Attached') : __('Edit')" :dusk="viaManyToMany
            ? `${resource['id'].value}-edit-attached-button`
            : `${resource['id'].value}-edit-button`
            " :href="updateURL" class="inline-flex items-center justify-center h-9 w-9" :class="resource.authorizedToUpdate
              ? 'text-gray-500 dark:text-gray-400'
              : 'disabled:cursor-not-allowed disabled:opacity-50',
              resourceName === 'categories' || resourceName === 'email-templates' ? 'edit_btn' : ''
              " :disabled="!resource.authorizedToUpdate" @click.stop>
        <span class="flex items-center gap-1">
          <span>
            <Icon name="pencil-square" type="outline"/>
          </span>
          <template v-if="resourceName === 'categories' || resourceName === 'email-templates'">
            <p class="font-semibold">Edit</p>
          </template>
        </span>
                </Link>

                <!-- Delete Resource Link -->
                <Button v-if="
          authorizedToDeleteAnyResources &&
          (!resource.softDeleted || viaManyToMany)
        " @click.stop="openDeleteModal" v-tooltip.click="__(viaManyToMany ? 'Detach' : 'Delete')"
                        :aria-label="__(viaManyToMany ? 'Detach' : 'Delete')"
                        :dusk="`${resource.id.value}-delete-button`"
                        icon="trash" variant="action" :disabled="!resource.authorizedToDelete"/>

                <!-- Restore Resource Link -->
                <Button v-if="
          authorizedToRestoreAnyResources &&
          resource.softDeleted &&
          !viaManyToMany
        " v-tooltip.click="__('Restore')" :aria-label="__('Restore')" :disabled="!resource.authorizedToRestore"
                        :dusk="`${resource.id.value}-restore-button`" type="button" @click.stop="openRestoreModal"
                        icon="arrow-path"
                        variant="action"/>

                <DeleteResourceModal :mode="viaManyToMany ? 'detach' : 'delete'" :show="deleteModalOpen"
                                     @close="closeDeleteModal" @confirm="confirmDelete">
                    <ModalHeader v-text="__('Delete')"/>
                    <ModalContent>
                        <p class="leading-normal">
                            {{ __('Are you sure you want to delete this ') }}
                            {{ pluralToSingular(resourceName) }}?
                        </p>
                    </ModalContent>
                </DeleteResourceModal>

                <RestoreResourceModal :show="restoreModalOpen" @close="closeRestoreModal" @confirm="confirmRestore">
                    <ModalHeader v-text="__('Restore Resource')"/>
                    <ModalContent>
                        <p class="leading-normal">
                            {{ __('Are you sure you want to restore this resource?') }}
                        </p>
                    </ModalContent>
                </RestoreResourceModal>
            </div>
        </td>
    </tr>

    <PreviewResourceModal v-if="previewModalOpen" :resource-id="resource.id.value" :resource-name="resourceName"
                          :show="previewModalOpen" @close="closePreviewModal" @confirm="closePreviewModal"/>
</template>

<script>
import filter from 'lodash/filter'
import {Inertia} from '@inertiajs/inertia'
import {mapGetters} from 'vuex'
import {Button, Checkbox, Icon} from 'laravel-nova-ui'

export default {
    components: {
        Button,
        Checkbox,
        Icon,
    },

    emits: ['actionExecuted'],

    inject: [
        'resourceHasId',
        'authorizedToViewAnyResources',
        'authorizedToUpdateAnyResources',
        'authorizedToDeleteAnyResources',
        'authorizedToRestoreAnyResources',
    ],

    props: [
        'actionsAreAvailable',
        'actionsEndpoint',
        'checked',
        'clickAction',
        'deleteResource',
        'queryString',
        'relationshipType',
        'resource',
        'resourceName',
        'resourcesSelected',
        'restoreResource',
        'selectedResources',
        'shouldShowColumnBorders',
        'tableStyle',
        'testId',
        'updateSelectionStatus',
        'viaManyToMany',
        'viaRelationship',
        'viaResource',
        'viaResourceId',
    ],

    data: () => ({
        commandPressed: false,
        deleteModalOpen: false,
        restoreModalOpen: false,
        previewModalOpen: false,
        showHiddenRows: false,
        shouldShowCheckboxes: false,
        categoriesData: [],
        emailTemplateData: []
    }),

    created() {
        this.shouldShowCheckboxes = this.resourceName === 'products';
    },

    beforeMount() {
        this.isSelected = this.selectedResources.indexOf(this.resource) > -1
    },

    mounted() {
        window.addEventListener('keydown', this.handleKeydown)
        window.addEventListener('keyup', this.handleKeyup)

        if (this.resourceName == 'email-templates') {
            const templates = Nova.config('emailTemplates');
            this.emailTemplateData = templates;
        } else {
            const categories = Nova.config('categories');
            this.categoriesData = categories;
        }

        console.log("resource: ", this.resource);
    },

    beforeUnmount() {
        window.removeEventListener('keydown', this.handleKeydown)
        window.removeEventListener('keyup', this.handleKeyup)
    },

    methods: {
        /**
         * Select the resource in the parent component
         */
        toggleSelection() {
            this.updateSelectionStatus(this.resource)
        },

        handleKeydown(e) {
            if (e.key === 'Meta' || e.key === 'Control') {
                this.commandPressed = true
            }
        },

        handleKeyup(e) {
            if (e.key === 'Meta' || e.key === 'Control') {
                this.commandPressed = false
            }
        },

        handleClick(e) {
            if (this.resourceHasId === false) {
                return
            } else {
                this.toggleRows();
                return
            }
        },

        navigateToDetailView(e) {
            if (!this.resource.authorizedToView) {
                return
            }
            this.commandPressed
                ? window.open(this.viewURL, '_blank')
                : Inertia.visit(this.viewURL)
        },

        navigateToEditView(e) {
            if (!this.resource.authorizedToUpdate) {
                return
            }
            this.commandPressed
                ? window.open(this.updateURL, '_blank')
                : Inertia.visit(this.updateURL)
        },

        navigateToPreviewView(e) {
            if (!this.resource.authorizedToView) {
                return
            }
            this.openPreviewModal()
        },

        openPreviewModal() {
            this.previewModalOpen = true
        },

        closePreviewModal() {
            this.previewModalOpen = false
        },

        openDeleteModal() {
            this.deleteModalOpen = true
        },

        confirmDelete() {
            this.deleteResource(this.resource)
            this.closeDeleteModal()
        },

        closeDeleteModal() {
            this.deleteModalOpen = false
        },

        openRestoreModal() {
            this.restoreModalOpen = true
        },

        confirmRestore() {
            this.restoreResource(this.resource)
            this.closeRestoreModal()
        },

        closeRestoreModal() {
            this.restoreModalOpen = false
        },

        toggleRows() {
            const parentId = this.resource.id.value;
            const elementsToShow = document.querySelectorAll(`.parent-id-${parentId}`);
            const elementsToHide = document.querySelectorAll(`.main-parent-id-${parentId}`);

            const isRowVisible = Array.from(elementsToShow).some(element => element.style.display !== 'none');

            if (isRowVisible) {
                elementsToShow.forEach(element => {
                    element.style.display = 'none';
                });
                elementsToHide.forEach(element => {
                    element.style.display = 'none';
                });
            } else {
                elementsToShow.forEach(element => {
                    element.style.display = '';
                });
            }

            this.showHiddenRows = !isRowVisible;
        },

        findParentAndCheckLastChild() {
            if (!this.resource.fields[3]) {
                return false;
            }

            const depth = this.resource.fields[4]?.value;

            if (depth !== 2) {
                return false;
            }

            const rowId = this.resource.id.value;
            const currentData = this.resourceName == 'email-templates' ? this.emailTemplateData : this.categoriesData;
            if (!currentData.length) {
                return false;
            }
            const rowParentId = this.resource.fields[3]?.value;

            if (!rowParentId) {
                return false;
            }

            const parentCategory = currentData.filter(category => category.id === rowParentId);
            if (!parentCategory.length) {
                return false;
            }
            const grandParentCategoryId = parentCategory[0].parent_id;
            const children = currentData.filter(category => category.parent_id === grandParentCategoryId);

            if (children.length === 0) {
                return false;
            }

            if (children.length > 0) {
                const lastChild = children.sort((a, b) => a.sort_index - b.sort_index).pop();

                const lastChildChildren = currentData.filter(category => category.parent_id === lastChild.id);

                return lastChildChildren.some(child => child.id === rowId);
            }

            return false;
        },

        pluralToSingular(word) {
            const irregularPlurals = {
                "children": "child",
                "feet": "foot",
                "teeth": "tooth",
                "mice": "mouse",
                "geese": "goose",
                "men": "man",
                "women": "woman",
                "people": "person",
                "cacti": "cactus",
                "fungi": "fungus",
                "nuclei": "nucleus",
                "alumni": "alumnus"
            };

            const uncountableNouns = ["sheep", "deer", "moose", "fish", "series", "species"];

            // If it's an irregular plural, return the singular form
            if (irregularPlurals[word.toLowerCase()]) {
                return irregularPlurals[word.toLowerCase()];
            }

            // If it's an uncountable noun, return it as is
            if (uncountableNouns.includes(word.toLowerCase())) {
                return word;
            }

            // Handle -ies → -y (e.g., "cities" → "city")
            if (word.endsWith("ies")) {
                return word.slice(0, -3) + "y";
            }

            // Handle -ves → -f (e.g., "wolves" → "wolf")
            if (word.endsWith("ves")) {
                return word.slice(0, -3) + "f";
            }

            // Handle regular plurals (words ending in "es" or "s")
            if (word.endsWith("es") && !word.endsWith("ss")) {
                return word.slice(0, -2);
            }
            if (word.endsWith("s") && !word.endsWith("ss")) {
                return word.slice(0, -1);
            }


            return word;
        }
    },

    computed: {
        ...mapGetters(['currentUser']),

        updateURL() {
            if (this.viaManyToMany) {
                return this.$url(
                    `/resources/${this.viaResource}/${this.viaResourceId}/edit-attached/${this.resourceName}/${this.resource.id.value}`,
                    {
                        viaRelationship: this.viaRelationship,
                        viaPivotId: this.resource.id.pivotValue,
                    }
                )
            }

            return this.$url(
                `/resources/${this.resourceName}/${this.resource.id.value}/edit`,
                {
                    viaResource: this.viaResource,
                    viaResourceId: this.viaResourceId,
                    viaRelationship: this.viaRelationship,
                }
            )
        },

        viewURL() {
            return this.$url(
                `/resources/${this.resourceName}/${this.resource.id.value}`
            )
        },

        availableActions() {
            return filter(this.resource.actions, a => a.showOnTableRow)
        },

        shouldShowTight() {
            return this.tableStyle === 'tight'
        },

        handleClick(e) {
            if (this.resourceHasId === false) {
                return
            } else if (this.clickAction === 'edit') {
                return this.navigateToEditView(e)
            } else if (this.clickAction === 'select') {
                return this.toggleSelection()
            } else if (this.clickAction === 'ignore') {
                return
            } else if (this.clickAction === 'detail') {
                return this.navigateToDetailView(e)
            } else if (this.clickAction === 'preview') {
                return this.navigateToPreviewView(e)
            } else {
                return this.navigateToDetailView(e)
            }
        },

        shouldShowActionDropdown() {
            return this.availableActions.length > 0 || this.userHasAnyOptions
        },

        shouldShowPreviewLink() {
            return this.resource.authorizedToView && this.resource.previewHasFields
        },

        userHasAnyOptions() {
            return (
                this.resourceHasId &&
                (this.resource.authorizedToReplicate ||
                    this.shouldShowPreviewLink ||
                    this.canBeImpersonated)
            )
        },

        canBeImpersonated() {
            return (
                this.currentUser.canImpersonate && this.resource.authorizedToImpersonate
            )
        },
    }
}
</script>

<style scoped>
.resource-categories table {
    border-collapse: collapse;
    position: relative;
}

.resource-email-templates table {
    border-collapse: collapse;
    position: relative;
}
</style>
