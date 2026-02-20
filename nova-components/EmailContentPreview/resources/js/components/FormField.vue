<template>
  <div class="container">
    <div class="editors">
      <div class="add-section">
        <h3 class='font-semibold'>Add Child Placeholder Sections</h3>
        <div class="input-container">
          <input v-model="newPlaceholder" @keyup.enter="addPlaceholder" placeholder="Enter new Placeholder" />
          <button type="button" class="plus-icon" @click="addPlaceholder">+</button>
        </div>

        <div class="selected-placeholders">
          <span v-for="(section, index) in selectedSections" :key="index" class="tag">
            {{ section }} <span @click="removePlaceholder(index)">×</span>
          </span>
        </div>
      </div>

      <div class="placeholders-container">
        <h3 class='font-semibold'>Available Placeholder</h3>
        <ul class="placeholder-list">
          <li v-for="placeholder in placeholders" :key="placeholder.id" class="placeholder-item"
            @mouseover="hoveredPlaceholder = placeholder.id" @mouseleave="hoveredPlaceholder = null" @click="copyToClipboard(placeholder.placeholder_code)">
            <component :is="getIcon(placeholder.placeholder_name)" class="icon" />
            {{ placeholder.placeholder_name }}
            <button type="button" @click.stop="copyToClipboard(placeholder.placeholder_code)" class="copy-btn">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M11.5 4.875V3C11.5 1.96447 10.6605 1.125 9.625 1.125H2.75C1.71447 1.125 0.875 1.96447 0.875 3V9.875C0.875 10.9105 1.71447 11.75 2.75 11.75H4.625M11.5 4.875H12.75C13.7855 4.875 14.625 5.71447 14.625 6.75V13C14.625 14.0355 13.7855 14.875 12.75 14.875H6.5C5.46447 14.875 4.625 14.0355 4.625 13V11.75M11.5 4.875H6.5C5.46447 4.875 4.625 5.71447 4.625 6.75V11.75"
                  stroke="#454C52" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
          </li>
        </ul>
      </div>
      <div class="editor" v-if="selectedSections.includes('html_heading')">
        <h3 class='font-semibold'>HTML - Heading</h3>
        <Codemirror v-model="section1" :extensions="extensions" />
        <!-- <textarea v-model="section1"></textarea> -->
      </div>
      <div class="editor" v-if="selectedSections.includes('html_main_section')">
        <h3 class='font-semibold'>HTML - main_section</h3>
        <Codemirror v-model="section2" :extensions="extensions" />
        <!-- <textarea v-model="section2"></textarea> -->
      </div>
      <div class="editor" v-if="selectedSections.includes('html_bottom_section')">
        <h3 class='font-semibold'>HTML - bottom_section</h3>
        <Codemirror v-model="section3" :extensions="extensions" />
        <!-- <textarea v-model="section3"></textarea> -->
      </div>
    </div>

    <input type="hidden" name="html_heading" :value="section1">
    <input type="hidden" name="html_main_section" :value="section2">
    <input type="hidden" name="html_bottom_section" :value="section3">

    <div v-if="errorMessage" class="error-message">{{ errorMessage }}</div>

    <div class="preview">
      <div class="output flex items-center justify-center">
        <div v-if="selectedSections.includes('html_heading')" v-html="section1"></div>
        <div v-if="selectedSections.includes('html_main_section')" v-html="section2"></div>
        <div v-if="selectedSections.includes('html_bottom_section')" v-html="section3"></div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, watch, defineEmits, onMounted } from 'vue';
import { Codemirror } from 'vue-codemirror';
import { EditorView, lineNumbers } from "@codemirror/view";
import { html } from '@codemirror/lang-html';
import { oneDark } from '@codemirror/theme-one-dark';
import { DependentFormField, HandlesValidationErrors } from 'laravel-nova';
import { UserIcon, HashtagIcon, CurrencyDollarIcon, BuildingOfficeIcon, LinkIcon, EnvelopeIcon, UsersIcon, BuildingStorefrontIcon, TruckIcon, DocumentCurrencyDollarIcon, DocumentCheckIcon, PhoneIcon } from '@heroicons/vue/24/solid';
import axios from 'axios';

export default {
  components: { Codemirror },
  mixins: [DependentFormField, HandlesValidationErrors],

  props: ['resourceName', 'resourceId', 'field'],

  setup(props, { emit }) {
    const section1 = ref(props.field?.html_heading || '');
    const section2 = ref(props.field?.html_main_section || '');
    const section3 = ref(props.field?.html_bottom_section || '');
    const selectedSections = ref(["html_main_section", "html_bottom_section"]);
    const newPlaceholder = ref("");

    const extensions = [
        html(),
        lineNumbers(),
        EditorView.lineWrapping,
    ];

    const addPlaceholder = () => {
      if (newPlaceholder.value.trim() && !selectedSections.value.includes(newPlaceholder.value)) {
        selectedSections.value.push(newPlaceholder.value);
      }
      newPlaceholder.value = "";
    };

    const removePlaceholder = (index) => {
      selectedSections.value.splice(index, 1);
    };

    const placeholders = ref([]);

    const icons = {
      "Order ID": HashtagIcon,
      "Customer First Name": UserIcon,
      "Customer Last Name": UserIcon,
      "Total": CurrencyDollarIcon,
      "Subtotal": CurrencyDollarIcon,
      "Order Management URL": LinkIcon,
      "Customer Email": EnvelopeIcon,
      "Seller Name": UserIcon,
      "Team Name": UsersIcon,
      "Brand Logo": BuildingStorefrontIcon,
      "Set Link": LinkIcon,
      "Delivery Amount": TruckIcon,
      "Tax Amount": DocumentCurrencyDollarIcon,
      "Status": DocumentCheckIcon,
      "Store Email": EnvelopeIcon,
      "Tracking Link": LinkIcon,
      "Store Contact Number": PhoneIcon,
      "Payment Amount": CurrencyDollarIcon,
      "Company Name": BuildingOfficeIcon
    };

    const templateId = props.resourceId ?? props.field?.id ?? null;

    const fetchPlaceholders = async () => {
      if (!templateId) return;
      try {
        const response = await axios.get(`/api/email-templates/${templateId}/placeholders`);
        placeholders.value = response.data;
      } catch (error) {
        console.error('Error fetching placeholders:', error);
      }
    };

    const copyToClipboard = (text) => {
      navigator.clipboard.writeText(text).then(() => {
        Nova.success(`Copied: ${text}`);
      });
    };

    const getIcon = (name) => {
      return icons[name] || HashtagIcon;
    };

    onMounted(() => {
      fetchPlaceholders();
    });

    watch([section1, section2, section3], () => {
      emit('update:modelValue', {
        ...props.field,
        html_heading: section1.value,
        html_main_section: section2.value,
        html_bottom_section: section3.value,
      });
    });

    return { section1, section2, section3, placeholders, copyToClipboard, getIcon, selectedSections, newPlaceholder, addPlaceholder, removePlaceholder, extensions };
  },

  methods: {
    fill(formData) {
      formData.append('html_heading', this.section1);
      formData.append('html_main_section', this.section2);
      formData.append('html_bottom_section', this.section3);
    },

    async fetchPlaceholders() {
      try {
        const response = await axios.get(`/api/email-templates/${this.templateId}/placeholders`);
        this.placeholders = response.data;
      } catch (error) {
        console.error('Error fetching placeholders:', error);
      }
    },
  },
};
</script>

<style scoped>
.container {
  display: flex;
  flex-direction: row;
  gap: 32px;
  width: 100%;
}

.editors {
  display: flex;
  flex-direction: column;
  gap: 32px;
  width: 50%;
}

.editor {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

textarea {
  width: 100%;
  height: 100px;
  padding: 10px 14px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 13px;
  font-family: Consolas, monospace !important;
  min-height: 136px;
  resize: none;
  color: #676E76;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.preview {
  width: 50%;
}

.output {
  padding: 10px;
  flex-direction: column;
  border-radius: 8px;
  height: 100%;
  background: #FCFCFC;
  box-shadow: 0 1px 4px 0 rgba(12, 12, 13, 0.05);
}

.output div {
  color: #454C52;
  max-width: 100%;
  word-wrap: break-word;
  overflow-wrap: break-word;
  white-space: pre-wrap;
}

.placeholders-container {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.placeholder-list {
  display: flex;
  flex-direction: column;
  flex-wrap: wrap;
  gap: 0 32px;
  max-height: 212px;
  height: 100%;
  list-style: none;
  padding: 0;
}

.placeholder-item {
  display: flex;
  align-items: center;
  padding: 8px;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s;
  width: 50%;
}

.placeholder-item:hover {
  background: #f0f0f0;
}

.icon {
  width: 20px;
  height: 20px;
  margin-right: 8px;
  color: #4a4a4a;
}

.copy-btn {
  margin-left: auto;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 16px;
  color: #454C52;
}

.add-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.input-container {
  display: flex;
  gap: 8px;
  position: relative;
  align-items: center;
}

input {
  width: 100%;
  height: 36px;
  padding: 8px 14px;
  border: 1px solid rgb(226, 232, 240);
  color: #24292E;
  border-radius: 8px;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, .1), 0 1px 2px -1px rgba(0, 0, 0, .1);;
}

input::placeholder{
    color: #9EA5AD;
}

.plus-icon {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 20px;
  cursor: pointer;
  color: #454C52;
}

.selected-placeholders {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.tag {
  background: #D9F9E6;
  color: #2F9461;
  padding: 6px 10px;
  border-radius: 8px;
  border: 2px solid #A7D1BB;
  cursor: pointer;
  font-size: 12px;
  box-shadow: 0px 1px 1px rgba(0, 0, 0, 0.12);
}

.tag span {
  margin-left: 6px;
  cursor: pointer;
}

.dark input {
    color: white;
    border: 1px solid rgba(241, 245, 249, 0.1);
    background-color: rgb(36, 41, 46);
}

.dark .output{
    background-color: rgb(36, 41, 46);
}
.dark .output div {
    color: #fff;
}
</style>

<style>
.cm-editor {
    min-height: 135px;
    background-color: #FFFFFF;
    border-radius: 6px;
    box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(103, 110, 118, 0.16), 0 2px 5px 0 rgba(103, 110, 118, 0.08);
    font-family: Consolas, monospace !important;

    overflow: hidden;
}

.cm-editor div {
    font-family: Consolas, monospace !important;
    font-size: 13px;
}
.cm-editor.cm-focused {
    outline: 2px solid #0C52E9;
}
.cm-activeLine,
.cm-activeLineGutter,
.cm-gutters {
    background-color: transparent !important;
}

.cm-content {
    color: #676E76;
}

.dark .cm-editor {
    border: 1px solid rgba(241, 245, 249, 0.1);
    background-color: rgb(36, 41, 46);
}
.dark .cm-content {
    color: #ffffff;
}

.dark .cm-gutters {
    border-right: 1px solid rgba(241, 245, 249, 0.1);
}
</style>
