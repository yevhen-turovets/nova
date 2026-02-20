<template>
    <div
        class="custom-select"
        :class="{isSeller: isSeller}"
        :tabindex="tabindex"
        @blur="open = false"
    >
        <div
            class="selected"
            :class="{open: open}"
            @click="open = !open"
        >
            <input
                name="search"
                v-model="searchQuery"
                class="w-full search-input"
                autoComplete="off"
            />

            <div v-if="!selectedOption" class="selected-option" :class="{ placeholder: !selectedOption, filtered: searchQuery.length > 0 }">
                {{ placeholder }}
            </div>
            <div class="selected-option" :class="{ filtered: searchQuery.length > 0 }" v-else-if="asHtml" v-html="selectedOption?.html"></div>
            <template v-else>
                {{ selectedOption.label }}
            </template>
            <svg class="dropdown-icon arrow" :class="{ arrowUp: open}" width="20.000000" height="20.000000" viewBox="0 0 20 20" fill="none"
                 xmlns="http://www.w3.org/2000/svg"
                 xmlns:xlink="http://www.w3.org/1999/xlink">
                <defs>
                    <clipPath id="clip530_48105">
                        <rect id="heroicons-outline/chevron-down" rx="0.000000" width="19.000000" height="19.000000"
                              transform="translate(0.500000 0.500000)" fill="white" fill-opacity="0"/>
                    </clipPath>
                </defs>
                <g clip-path="url(#clip530_48105)">
                    <path id="Vector 335" d="M16.25 6.87L10 13.12L3.75 6.87" stroke="currentColor"
                          stroke-opacity="1.000000"
                          stroke-width="1.500000" stroke-linejoin="round" stroke-linecap="round"/>
                </g>
            </svg>
        </div>
        <transition name="fade-dropdown">
            <div
                v-if="open"
                class="items"
            >
                <div v-if="filteredOptions.length === 0" class="item">No matches found</div>
                <div
                    class="item"
                    v-for="(option, i) of filteredOptions"
                    :key="i"
                    :class="{selectedOption: option.name === selectedOption?.name}"
                    @click="selectOption(option)"
                >
                    <span v-if="asHtml" v-html="option.html"></span>
                    <template v-else>
                        {{ option.label }}
                    </template>
                </div>
            </div>
        </transition>
    </div>

</template>

<script>
export default {
    emits: ['change'],

    inheritAttrs: false,
    props: {
        options: {
            type: Array,
            required: true,
            default: []
        },
        hasError: {type: Boolean, default: false},
        label: {default: 'label'},
        disabled: {type: Boolean, default: false},
        placeholder: {
            type: String
        },
        selected: {
            type: [Number, null],
            default: null
        },
        asHtml: {
            type: Boolean,
            default: false
        }
    },
    computed: {
        filteredOptions() {
            return this.options.filter(option =>
                option.label.toLowerCase().includes(this.searchQuery.toLowerCase())
            );
        }
    },
    methods: {
        selectOption(option) {
            this.selectedOption = option;
            this.open = false;
            this.searchQuery = '';
            this.$emit('change', option);
        },
        handleClickOutside(event) {
            if (!this.$el.contains(event.target)) {
                this.open = false;
                this.searchQuery = '';
            }
        }
        // isSelected(option) {
        //     return option.id === this.selected
        // },

        // isDisabled(option) {
        //     return option.disabled === true
        // },

        // resetSelection() {
        //     this.$refs.selectControl.selectedIndex = 0
        // },
    },
    data() {
        return {
            selectedOption: this.options.length > 0 && this.selected ? this.options.find(item => item.value === this.selected) : null,
            open: false,
            searchQuery: '',
            isSeller: false
        };
    },
    mounted() {
        const customData = Nova.config('customData');
        const roles = customData.currentUser.roles;
        this.isSeller = roles.some(item => item.name === 'seller');
        document.addEventListener('click', this.handleClickOutside);
    },
    beforeUnmount() {
        document.removeEventListener('click', this.handleClickOutside);
    },
};
</script>


<style scoped>
.custom-select {
    position: relative;
    width: 100%;
    text-align: left;
    outline: none;
}

.dropdown-icon {
    position: absolute;
    top: 50%;
    right: 14px;
    transform: translateY(-50%);
    color: #9ea5ad;
}

.arrow {
    transform-origin: center center;
    transition: transform 0.2s ease;
}

.arrowUp {
    transform: rotate(180deg) translateY(50%);
}

.selected {
    background-color: #ffffff;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, .05), 0 1px 2px -1px rgba(0, 0, 0, .1);
    padding: 8px 14px !important;
    cursor: pointer;
    user-select: none;
    font-size: 14px;
    font-weight: 400;
    line-height: 20px;
    color: var(--grey-900);
}
.search-block {
    position: sticky;
    top: 0;
    width: 100%;
    padding: 10px;
    background: #e5e7ea;
    max-height: 65px;
}

.selected-option.filtered {
    visibility: hidden;
}
.search-input:focus+.selected-option {
  opacity: 50%;
}

.search-input {
  border: none;
  cursor: text;
  position: absolute;
  z-index: 2;
  background: none transparent !important;
  box-shadow: none !important;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  outline: 0;
  padding: 8px 14px;
  font-family: 'Britti-Sans-Light';
}

input {
    background-color: inherit;
}

input:focus {
    outline: none;
    background-color: inherit;
}

.selected.open {
    border-bottom-width: 0;
    border-radius: 8px 8px 0px 0px;
}

.placeholder {
    color: #9ea5ad;
}

.items {
    border-radius: 0px 0px 6px 6px;
    overflow: hidden;
    box-shadow: 0px 2px 4px 0px #00000012;
    border: 1px solid #e0e0e0;

    position: absolute;
    background-color: #ffffff;
    left: 0;
    right: 0;
    z-index: 100000;
    max-height: 400px;
    overflow-y: auto;
    transform-origin: top;
}

.item {
    padding: 10px 14px !important;
    cursor: pointer;
    user-select: none;
    font-size: 14px;
    font-weight: 500;
    line-height: 20px;
    color: var(--grey-900);
}

.item:hover {
    background-color: #f2f2f2;
}

.selectedOption {
    font-weight: 600;
    color: var(--primary-blue);
    background-color: #f7f7f7;
    cursor: default;
}

.selectHide {
    display: none;
}

.dark .dropdown-icon {
    color: var(--primary-blue);
}

.dark .selected {
    background-color: var(--dark-card);
    color: white;
    border: 1px solid #323232;
}

.dark .search-block {
    background: #17181b;
}

.dark .items {
    background-color: var(--dark-card);
    border: 1px solid #323232;
}

.dark .item {
    color: white;
}

.dark .selectedOption {
    color: var(--primary-blue);
    background-color: var(--dark-sidebar);
}

.dark .item:hover {
    background-color: #3d3f41;
}

.isSeller .selectedOption,
.isSeller .dropdown-icon {
    color: #D41F79 !important;
}

/* #region Dropdown animation */
/* .fade-dropdown-enter-active, .fade-dropdown-leave-active {
  transition: opacity 0.2s ease, transform 0.1s ease;
}

.fade-dropdown-enter-from, .fade-dropdown-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.fade-dropdown-enter-to, .fade-dropdown-leave-from {
  opacity: 1;
  transform: translateY(0);
} */
.fade-dropdown-enter-active {
  animation: openDropdown 0.2s ease-out forwards;
}

.fade-dropdown-leave-active {
  animation: closeDropdown 0.2s ease-in forwards;
}
/* #endregion */

@keyframes openDropdown {
  0% {
    opacity: 0;
    transform: scaleY(0);
  }
  100% {
    opacity: 1;
    transform: scaleY(1);
  }
}

@keyframes closeDropdown {
  0% {
    opacity: 1;
    transform: scaleY(1);
  }
  100% {
    opacity: 0;
    transform: scaleY(0);
  }
}
</style>


