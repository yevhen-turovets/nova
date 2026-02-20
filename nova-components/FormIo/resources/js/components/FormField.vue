<template>
  <div class="w-full formio">
    <iframe class="w-full h-full" ref="formIframe" :src="`/formedit/index.html?id=${id}`"></iframe>
    <input type="hidden" name="json" :value="formJson">
  </div>
</template>

<script>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue';
import { DependentFormField, HandlesValidationErrors } from 'laravel-nova';

export default {
  mixins: [DependentFormField, HandlesValidationErrors],

  props: ['resourceName', 'resourceId', 'field'],

  setup(props, { emit }) {
    const id = ref(props.field?.id || '');
    const formJson = ref(props.field?.json || '');
    const formIframe = ref(null);
    const formJsonCache = ref(props.field?.json || { components: [] });

    const saveBeforeNova = async () => {
      if (formIframe.value && formIframe.value.contentWindow) {
        formIframe.value.contentWindow.postMessage("saveForm", "*");

        console.log("Sent 'saveForm' command to iFrame, waiting for JSON...");

        await new Promise((resolve) => {
          const listener = (event) => {
            if (event.data.type === "formJson") {
              console.log("Received updated JSON from iFrame:", event.data.data);

              if (event.data.data && event.data.data.components?.length > 0) {
                formJson.value = event.data.data;
                formJsonCache.value = event.data.data;
              } else {
                console.warn("Empty JSON received, restoring from cache...");
                formJson.value = formJsonCache.value || { components: [] };
              }

              const inputElement = document.querySelector('input[name="json"]');
              if (inputElement) {
                inputElement.value = JSON.stringify(formJson.value);
              }

              window.removeEventListener("message", listener);
              resolve();
            }
          };
          window.addEventListener("message", listener);
        });

        console.log("JSON updated, now submitting Nova form...");
        await new Promise((resolve) => setTimeout(resolve, 300));

        const formElement = document.querySelector('.component-update.resource-customisation-forms form');
        if (formElement) {
          console.log("Nova form is now submitting...");
          formElement.requestSubmit();
        } else {
          console.warn("Nova form not found!");
        }
      } else {
        console.warn("IFrame not ready!");
      }
    };

    const handleNovaSave = async (event) => {
      console.log("Save button clicked. Waiting for JSON update...");

      event.preventDefault();

      await saveBeforeNova();

      await new Promise((resolve) => setTimeout(resolve, 500));

      console.log("Now submitting Nova form...");
    };

    onMounted(() => {
      window.addEventListener("nova-save-clicked", handleNovaSave);

      document.addEventListener("change", (event) => {
        const dropdownSelector = '.component-update select, .component-update input';

        if (event.target.matches(dropdownSelector)) {
          console.log("Field updated! Restoring JSON...");
          formJson.value = formJsonCache.value || {};
        }
      });

      document.addEventListener("nova:update", () => {
        console.log("Nova updated fields, restoring JSON...");
        formJson.value = formJsonCache.value || {};
      });
    });

    onBeforeUnmount(() => {
      window.removeEventListener("nova-save-clicked", handleNovaSave);
    });

    watch(formJson, (newValue) => {
      if (newValue?.components?.length > 0) {
        formJsonCache.value = newValue;
      }
    }, { deep: true });

    const fill = (formData) => {
      console.log("Sending JSON to Nova:", formJson.value);

      if (!formJson.value || !formJson.value.components || formJson.value.components.length === 0) {
        console.warn("Empty JSON detected! Restoring from cache...");
        formJson.value = formJsonCache.value || { components: [] };
      }

      const jsonString = JSON.stringify(formJson.value);
      formData.delete('json');
      formData.append('json', jsonString);

      console.log("JSON sent to Nova via formData:", jsonString);
    };

    return {
      id,
      formJson,
      formIframe,
      handleNovaSave,
      fill
    };
  }
};
</script>

<style scoped>
.formio {
  height: 750px;
}
</style>
